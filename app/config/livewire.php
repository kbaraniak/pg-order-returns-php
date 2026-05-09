<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Class Namespace
    |--------------------------------------------------------------------------
    |
    | This value sets the root namespace for Livewire component classes in
    | your application. In addition to this namespace, the command and
    | component:view commands will also consider components.
    |
    | After changing this item, you will need to run the following command:
    | `php artisan livewire:publish`
    |
    */

    'class_namespace' => 'App\\Livewire',

    /*
    |--------------------------------------------------------------------------
    | View Path
    |--------------------------------------------------------------------------
    |
    | This value sets the view path that Livewire will use to resolve views.
    | Unlike view() which uses view.paths as root, Livewire will look for
    | components/views in this directory, then fall back to view.paths.
    |
    | After changing this item, you will need to run the following command:
    | `php artisan livewire:publish`
    |
    */

    'view_path' => base_path('resources/views/livewire'),

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | The default layout that will be used by components.
    |
    */

    'layout' => 'layouts.app',

    /*
    |--------------------------------------------------------------------------
    | Auto-Inject Alpine
    |--------------------------------------------------------------------------
    |
    | If set to `true`, Livewire will automatically inject Alpine into the
    | page if it detects that Alpine is missing. Alpine is required for
    | Livewire to function. If you set this to `false`, you are
    | responsible for including Alpine yourself.
    |
    */

    'inject_alpine' => true,

    /*
    |--------------------------------------------------------------------------
    | Auto-Inject Assets
    |--------------------------------------------------------------------------
    |
    | If set to `true`, Livewire will automatically inject its JavaScript
    | and CSS into the page if it detects that it's missing. If you set
    | this to `false`, you are responsible for including the CSS and
    | JavaScript yourself.
    |
    */

    'inject_assets' => true,

    /*
    |--------------------------------------------------------------------------
    | Auto-Inject Morph Marker
    |--------------------------------------------------------------------------
    |
    | If set to `true`, Livewire will automatically inject a "morph marker"
    | into the page if it detects that it's missing.
    |
    */

    'inject_morph_marker' => true,

    /*
    |--------------------------------------------------------------------------
    | Temporary File Upload Path
    |--------------------------------------------------------------------------
    |
    | The path where Livewire will store temporary files for file uploads.
    | The path is relative to the storage path. Update this only if you have
    | configured a custom storage path in your Laravel application.
    |
    */

    'temporary_file_upload_path' => 'livewire-tmp',

    /*
    |--------------------------------------------------------------------------
    | Temporary File Upload Cleanup
    |--------------------------------------------------------------------------
    |
    | Enable or disable automatic cleanup of temporary files after each
    | request. If disabled, you should periodically run the
    | `php artisan livewire:cleanup` command to remove old temporary files.
    |
    */

    'cleanup_temporary_files_after_hours' => 24,

    /*
    |--------------------------------------------------------------------------
    | Render On Redirect
    |--------------------------------------------------------------------------
    |
    | This value determines if Livewire should re-render after a redirect
    | has been issued from a Livewire component action.
    |
    */

    'render_on_redirect' => false,

    /*
    |--------------------------------------------------------------------------
    | Ignore User Defined Morph Marker
    |--------------------------------------------------------------------------
    |
    | This configuration value determines if Livewire should ignore custom
    | morph markers defined in your components or templates.
    |
    */

    'ignore_user_defined_morph_marker' => false,

];
