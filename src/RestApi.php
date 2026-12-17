<?php

/**
 * RestApi.php
 *
 * @author Your Name <username@example.com>
 * @license GPL-2.0-or-later http://www.gnu.org/licenses/gpl-2.0.txt
 * @link https://example.com/plugin-name
 */

declare(strict_types=1);

namespace Company\WordPress\PluginName;

use WP_REST_Response;
use WP_REST_Server;

use function add_action;
use function current_user_can;
use function register_rest_route;

/**
 * Register an example REST API endpoint.
 */
final class RestApi
{
    public function register(): void
    {
        add_action('rest_api_init', [$this, 'registerRoutes'], 10, 0);
    }

    public function registerRoutes(): void
    {
        register_rest_route(
            'plugin-slug/v1',
            '/example',
            [
                'methods' => WP_REST_Server::READABLE,
                'callback' => [$this, 'getExample'],
                'permission_callback' => [$this, 'canAccess'],
            ]
        );
    }

    public function canAccess(): bool
    {
        return current_user_can('manage_options');
    }

    public function getExample(): WP_REST_Response
    {
        return new WP_REST_Response(['message' => 'Hello from Plugin Name!']);
    }
}
