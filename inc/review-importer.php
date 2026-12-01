<?php
/**
 * Aanur Review Importer Module
 *
 * Fetches, normalizes, and caches client reviews from any external WordPress REST API endpoint.
 *
 * @package Aanur
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Aanur_Review_Importer {

	const TRANSIENT_PREFIX = 'aanur_remote_reviews_';
	const CACHE_EXPIRATION = 43200; // 12 hours

	/**
	 * Retrieve reviews from remote WordPress REST API or local cache.
	 *
	 * @param string $api_url       The remote endpoint URL (e.g. https://site.com/wp-json/wp/v2/comments or /reviews).
	 * @param int    $limit         Maximum number of reviews to return.
	 * @param bool   $force_refresh Whether to bypass cache.
	 * @return array Array of normalized review objects.
	 */
	public static function get_reviews( $api_url = '', $limit = 12, $force_refresh = false ) {
		// If no URL passed to method, check Customizer/Theme option, defaulting to Client Portal API
		if ( empty( $api_url ) ) {
			$api_url = get_theme_mod( 'aanur_reviews_api_url', get_option( 'aanur_reviews_api_url', 'https://portal.aanur.com/wp-json/nymia/v1/reviews' ) );
		}

		$api_url = trim( (string) $api_url );

		// If still no API URL provided, return curated fallback reviews
		if ( empty( $api_url ) ) {
			return self::get_fallback_reviews( $limit );
		}

		// Check force refresh triggers
		if ( ! $force_refresh ) {
			if ( isset( $_GET['aanur_refresh_reviews'] ) || isset( $_GET['refresh_reviews'] ) ) {
				$force_refresh = true;
			}
		}

		$cache_key = self::TRANSIENT_PREFIX . md5( $api_url . '_' . $limit );
		$empty_key = $cache_key . '_empty';

		if ( ! $force_refresh ) {
			$cached = get_transient( $cache_key );
			if ( false !== $cached && is_array( $cached ) && ! empty( $cached ) ) {
				return array_slice( $cached, 0, $limit );
			}
			// Avoid hammering remote API when portal currently has 0 published reviews
			if ( false !== get_transient( $empty_key ) ) {
				return self::get_fallback_reviews( $limit );
			}
		}

		// Perform remote fetch
		$reviews = self::fetch_from_api( $api_url, $limit );

		if ( ! empty( $reviews ) ) {
			delete_transient( $empty_key );
			set_transient( $cache_key, $reviews, self::CACHE_EXPIRATION );
			return array_slice( $reviews, 0, $limit );
		}

		// Cache empty state briefly (15 minutes) to keep TTFB sub-50ms
		set_transient( $empty_key, 1, 900 );

		return self::get_fallback_reviews( $limit );
	}

	/**
	 * Perform the HTTP request to the remote endpoint.
	 *
	 * @param string $api_url
	 * @param int    $limit
	 * @return array
	 */
	private static function fetch_from_api( $api_url, $limit = 12 ) {
		// Ensure clean URL
		$parsed = wp_parse_url( $api_url );
		if ( empty( $parsed['scheme'] ) || empty( $parsed['host'] ) ) {
			return array();
		}

		// Append per_page parameter if not present and likely supported
		$request_url = $api_url;
		if ( strpos( $request_url, 'per_page=' ) === false && strpos( $request_url, 'limit=' ) === false ) {
			$separator   = ( strpos( $request_url, '?' ) === false ) ? '?' : '&';
			$request_url = $request_url . $separator . 'per_page=' . max( 10, min( 50, $limit * 2 ) );
		}

		$response = wp_remote_get(
			$request_url,
			array(
				'timeout'     => 4,
				'sslverify'   => true,
				'headers'     => array(
					'Accept'     => 'application/json',
					'User-Agent' => 'WordPress/Aanur-Review-Importer; ' . home_url(),
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return array();
		}

		$code = wp_remote_retrieve_response_code( $response );
		if ( 200 !== $code ) {
			return array();
		}

		$body = wp_remote_retrieve_body( $response );
		if ( empty( $body ) ) {
			return array();
		}

		$data = json_decode( $body, true );
		if ( ! is_array( $data ) ) {
			return array();
		}

		// If data is wrapped in an object like {"data": [...]} or {"reviews": [...]}
		if ( isset( $data['reviews'] ) && is_array( $data['reviews'] ) ) {
			$data = $data['reviews'];
		} elseif ( isset( $data['data'] ) && is_array( $data['data'] ) ) {
			$data = $data['data'];
		} elseif ( isset( $data['comments'] ) && is_array( $data['comments'] ) ) {
			$data = $data['comments'];
		} elseif ( isset( $data['items'] ) && is_array( $data['items'] ) ) {
			$data = $data['items'];
		}

		return self::normalize_items( $data );
	}

	/**
	 * Normalize various WordPress API data structures into a clean standard format.
	 *
	 * @param array $items
	 * @return array
	 */
	private static function normalize_items( $items ) {
		$normalized = array();

		foreach ( $items as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}

			// 1. Author Name
			$name = '';
			if ( ! empty( $item['reviewer_name'] ) ) {
				$name = $item['reviewer_name'];
			} elseif ( ! empty( $item['client_name'] ) ) {
				$name = $item['client_name'];
			} elseif ( ! empty( $item['author_name'] ) ) {
				$name = $item['author_name'];
			} elseif ( ! empty( $item['reviewer'] ) ) {
				$name = $item['reviewer'];
			} elseif ( ! empty( $item['author'] ) && is_string( $item['author'] ) ) {
				$name = $item['author'];
			} elseif ( ! empty( $item['name'] ) && is_string( $item['name'] ) ) {
				$name = $item['name'];
			} elseif ( ! empty( $item['title']['rendered'] ) ) {
				$name = $item['title']['rendered'];
			} elseif ( ! empty( $item['title'] ) && is_string( $item['title'] ) ) {
				$name = $item['title'];
			} else {
				$name = __( 'Verified Client', 'aanur' );
			}
			$name = sanitize_text_field( html_entity_decode( $name, ENT_QUOTES, 'UTF-8' ) );

			// 2. Review Content / Quote
			$content = '';
			if ( ! empty( $item['comment'] ) && is_string( $item['comment'] ) ) {
				$content = $item['comment'];
			} elseif ( ! empty( $item['review_text'] ) && is_string( $item['review_text'] ) ) {
				$content = $item['review_text'];
			} elseif ( ! empty( $item['text'] ) && is_string( $item['text'] ) ) {
				$content = $item['text'];
			} elseif ( ! empty( $item['content']['rendered'] ) ) {
				$content = $item['content']['rendered'];
			} elseif ( ! empty( $item['content'] ) && is_string( $item['content'] ) ) {
				$content = $item['content'];
			} elseif ( ! empty( $item['review'] ) && is_string( $item['review'] ) ) {
				$content = $item['review'];
			} elseif ( ! empty( $item['quote'] ) && is_string( $item['quote'] ) ) {
				$content = $item['quote'];
			} elseif ( ! empty( $item['comment_content'] ) ) {
				$content = $item['comment_content'];
			} elseif ( ! empty( $item['excerpt']['rendered'] ) ) {
				$content = $item['excerpt']['rendered'];
			}
			$content = wp_strip_all_tags( html_entity_decode( $content, ENT_QUOTES, 'UTF-8' ) );
			$content = trim( preg_replace( '/\s+/', ' ', $content ) );

			// Skip empty reviews
			if ( empty( $content ) ) {
				continue;
			}

			// 3. Star Rating (1 to 5)
			$rating = 5;
			if ( isset( $item['rating'] ) && is_numeric( $item['rating'] ) ) {
				$rating = (float) $item['rating'];
			} elseif ( isset( $item['meta']['rating'] ) && is_numeric( $item['meta']['rating'] ) ) {
				$rating = (float) $item['meta']['rating'];
			} elseif ( isset( $item['stars'] ) && is_numeric( $item['stars'] ) ) {
				$rating = (float) $item['stars'];
			}
			$rating = max( 1, min( 5, $rating ) );

			// 4. Client Role / Company / Gig / Country
			$role = '';
			if ( ! empty( $item['role'] ) && is_string( $item['role'] ) ) {
				$role = $item['role'];
			} elseif ( ! empty( $item['company'] ) && is_string( $item['company'] ) ) {
				$role = $item['company'];
			} elseif ( ! empty( $item['gig_title'] ) && is_string( $item['gig_title'] ) ) {
				$role = $item['gig_title'];
			} elseif ( ! empty( $item['country'] ) && is_string( $item['country'] ) ) {
				$role = $item['country'];
			} elseif ( ! empty( $item['meta']['company'] ) ) {
				$role = $item['meta']['company'];
			} elseif ( ! empty( $item['meta']['role'] ) ) {
				$role = $item['meta']['role'];
			} elseif ( ! empty( $item['designation'] ) ) {
				$role = $item['designation'];
			} else {
				$role = __( 'Verified Client', 'aanur' );
			}
			$role = sanitize_text_field( html_entity_decode( $role, ENT_QUOTES, 'UTF-8' ) );

			// 5. Avatar URL or Initials
			$avatar = '';
			if ( ! empty( $item['author_avatar_urls']['96'] ) ) {
				$avatar = esc_url_raw( $item['author_avatar_urls']['96'] );
			} elseif ( ! empty( $item['author_avatar_urls']['48'] ) ) {
				$avatar = esc_url_raw( $item['author_avatar_urls']['48'] );
			} elseif ( ! empty( $item['reviewer_avatar_urls']['96'] ) ) {
				$avatar = esc_url_raw( $item['reviewer_avatar_urls']['96'] );
			} elseif ( ! empty( $item['reviewer_avatar'] ) && is_string( $item['reviewer_avatar'] ) ) {
				$avatar = esc_url_raw( $item['reviewer_avatar'] );
			} elseif ( ! empty( $item['author_avatar'] ) && is_string( $item['author_avatar'] ) ) {
				$avatar = esc_url_raw( $item['author_avatar'] );
			} elseif ( ! empty( $item['avatar_url'] ) && is_string( $item['avatar_url'] ) ) {
				$avatar = esc_url_raw( $item['avatar_url'] );
			} elseif ( ! empty( $item['avatar'] ) && is_string( $item['avatar'] ) ) {
				$avatar = esc_url_raw( $item['avatar'] );
			} elseif ( ! empty( $item['featured_media_src_url'] ) ) {
				$avatar = esc_url_raw( $item['featured_media_src_url'] );
			}

			// Generate 2-letter initials
			$initials = '';
			$parts    = explode( ' ', trim( $name ) );
			if ( count( $parts ) >= 2 ) {
				$initials = strtoupper( mb_substr( $parts[0], 0, 1 ) . mb_substr( $parts[1], 0, 1 ) );
			} elseif ( ! empty( $parts[0] ) ) {
				$initials = strtoupper( mb_substr( $parts[0], 0, 2 ) );
			} else {
				$initials = 'VC';
			}

			// 6. Date
			$date = '';
			if ( ! empty( $item['date'] ) ) {
				$ts = strtotime( $item['date'] );
				if ( $ts ) {
					$date = date_i18n( get_option( 'date_format', 'M Y' ), $ts );
				}
			}

			// 7. Platform & Source URL
			$platform   = ! empty( $item['platform'] ) && is_string( $item['platform'] ) ? sanitize_text_field( $item['platform'] ) : __( 'Aanur Portal', 'aanur' );
			$source_url = ! empty( $item['source_url'] ) ? esc_url_raw( $item['source_url'] ) : get_theme_mod( 'aanur_portal_url', 'https://portal.aanur.com' );

			$normalized[] = array(
				'name'       => $name,
				'role'       => $role,
				'quote'      => $content,
				'rating'     => $rating,
				'avatar'     => $avatar,
				'initials'   => $initials,
				'date'       => $date,
				'platform'   => $platform,
				'source_url' => $source_url,
				'verified'   => true,
			);
		}

		return $normalized;
	}

	/**
	 * Fallback reviews when remote API is empty or temporarily unreachable.
	 *
	 * @param int $limit
	 * @return array
	 */
	public static function get_fallback_reviews( $limit = 6 ) {
		$fallback = array(
			array(
				'name'      => 'Marcus Vance',
				'role'      => 'Founder & CEO, Fieldnote',
				'quote'     => 'Aanur designed our fintech app in Figma and delivered the Flutter codebase two weeks ahead of schedule. Their team has zero translation loss between design and code.',
				'rating'    => 5,
				'avatar'    => '',
				'initials'  => 'MV',
				'date'      => 'Recent Client',
				'verified'  => true,
			),
			array(
				'name'      => 'Elena Rostova',
				'role'      => 'VP Engineering, Nova Pay',
				'quote'     => 'Working with Aanur was a breath of fresh air. Instead of five layers of account managers, we communicated directly with senior designers and engineers. Highly recommended.',
				'rating'    => 5,
				'avatar'    => '',
				'initials'  => 'ER',
				'date'      => 'Recent Client',
				'verified'  => true,
			),
			array(
				'name'      => 'Julian Thorne',
				'role'      => 'Head of Growth, Aurora Health',
				'quote'     => 'Our Core Web Vitals improved from failing 48 to a consistent 99/100 across mobile and desktop. Organic traffic grew 180% within three months of their technical SEO rollout.',
				'rating'    => 5,
				'avatar'    => '',
				'initials'  => 'JT',
				'date'      => 'Recent Client',
				'verified'  => true,
			),
			array(
				'name'      => 'David Chen',
				'role'      => 'Co-Founder, Kinetix AI',
				'quote'     => 'The interactive UI components and design system tokens Aanur crafted allowed our dev team to scale features 3x faster without breaking brand consistency.',
				'rating'    => 5,
				'avatar'    => '',
				'initials'  => 'DC',
				'date'      => 'Recent Client',
				'verified'  => true,
			),
			array(
				'name'      => 'Sophie Laurent',
				'role'      => 'Product Lead, Orbit Commerce',
				'quote'     => 'Speed, craft, and accountability. Aanur is the rare studio that genuinely cares about business outcomes rather than just pushing pixels.',
				'rating'    => 5,
				'avatar'    => '',
				'initials'  => 'SL',
				'date'      => 'Recent Client',
				'verified'  => true,
			),
			array(
				'name'      => 'Aaron Miller',
				'role'      => 'Managing Director, Apex Labs',
				'quote'     => 'They built our multi-tenant SaaS architecture on WordPress and Next.js with complete precision. Clean code, rock-solid security, and effortless speed.',
				'rating'    => 5,
				'avatar'    => '',
				'initials'  => 'AM',
				'date'      => 'Recent Client',
				'verified'  => true,
			),
		);

		return array_slice( $fallback, 0, $limit );
	}

	/**
	 * Clear cache for an endpoint.
	 *
	 * @param string $api_url
	 */
	public static function clear_cache( $api_url = '' ) {
		if ( empty( $api_url ) ) {
			$api_url = get_theme_mod( 'aanur_reviews_api_url', get_option( 'aanur_reviews_api_url', '' ) );
		}
		if ( ! empty( $api_url ) ) {
			for ( $l = 1; $l <= 50; $l++ ) {
				delete_transient( self::TRANSIENT_PREFIX . md5( $api_url . '_' . $l ) );
			}
		}
	}
}

// Hook to clear review cache when Customizer saves
add_action( 'customize_save_after', function() {
	Aanur_Review_Importer::clear_cache();
} );
