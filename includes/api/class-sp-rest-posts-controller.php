<?php

if ( class_exists( 'WP_REST_Posts_Controller' ) ) {
	class SP_REST_Posts_Controller extends WP_REST_Posts_Controller {
		public function __construct( $post_type ) {
			parent::__construct( $post_type );
			$this->namespace = 'sportspress/v2';
		}

		public function check_read_permission( $post ) {
			if ( 'sp_event' === $post->post_type ) {
				if ( in_array( $post->post_status, array( 'publish', 'future' ) ) || current_user_can( 'read_post', $post->ID ) ) {
					return true;
				}
			} else {
				return WP_REST_Posts_Controller::check_read_permission( $post );
			}
		}

		/**
		 * Add custom fields to the response, unless the post is password protected
		 * and the request is not allowed to access its content.
		 *
		 * @param array           $response_data Prepared response data.
		 * @param WP_REST_Request $request       Current request.
		 *
		 * @return array
		 */
		protected function add_additional_fields_to_object( $response_data, $request ) {
			// The ID is missing when it is not one of the requested _fields, so fall back to the global post set by the parent class.
			$post = get_post( isset( $response_data['id'] ) ? $response_data['id'] : null );

			if ( ! $post || ( ! empty( $post->post_password ) && ! $this->can_access_password_content( $post, $request ) ) ) {
				return $response_data;
			}

			return parent::add_additional_fields_to_object( $response_data, $request );
		}
	}
}
