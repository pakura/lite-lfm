# Lite LFM

Lightweight Laravel file manager package with a simple grid UI, disk switcher, and context menu for selecting and downloading files from your configured storage disks.

## Requirements

- PHP 8.2+
- Laravel 11 or 12

## Installation

1. Install the package via Composer:

   ```bash
   composer require pakura/lite-lfm
   ```

2. Publish package resources (choose what you need):

   ```bash
   # Configuration
   php artisan vendor:publish --provider="Pakura\Lfm\LiteLfmServiceProvider" --tag=lite-lfm-config

   # Views
   php artisan vendor:publish --provider="Pakura\Lfm\LiteLfmServiceProvider" --tag=lite-lfm-views

   # Public assets (JS/CSS)
   php artisan vendor:publish --provider="Pakura\Lfm\LiteLfmServiceProvider" --tag=lite-lfm-assets
   ```

3. (Optional) Run migrations if the package ships any database changes (migrations are auto-loaded by the service provider):

   ```bash
   php artisan migrate
   ```

## Configuration

The published config file `config/lite-lfm.php` is driven by environment variables:

- `LFM_DISKS` (comma separated, default: `local,s3,public`)
- `LFM_DEFAULT_DISK` (default: `local`)
- `LFM_DEFAULT_PATH` (default: `upload`)

Key options inside the config file:

- `disks`: array of disk names exposed in the UI.
- `default_disk`: disk used when none is provided on the request.
- `default_path`: starting path when no `path` query parameter is present.
- `root`: closure that can scope storage paths per user (defaults to `users/{id}` for authenticated users or `guests`).
- `authorize`: closure that controls access to actions (defaults to allowing authenticated users).

## Routing & Usage

- The package registers a single route under the `api` middleware: `GET /lite-lfm` (route name: `lite-lfm.index`).
- Query parameters:
  - `disk` – optional, defaults to `lite-lfm.default_disk`.
  - `path` – optional, defaults to `lite-lfm.default_path`.

### Basic link or iframe

```blade
{{-- Direct link --}}
<a href="{{ route('lite-lfm.index', ['disk' => 'public', 'path' => 'upload']) }}" target="_blank">Open Lite LFM</a>

{{-- Embed in an iframe --}}
<iframe src="{{ route('lite-lfm.index') }}" style="width:100%;height:600px;border:0;"></iframe>
```

### Receiving the selected file

Double-clicking a file or choosing **Select** in the context menu posts a message to the parent window. Listen for it to get the selected path:

```html
<script>
window.addEventListener('message', (event) => {
    // event.data.url contains the selected file path (relative to the disk)
    console.log('Selected file:', event.data.url);
});
</script>
```

### UI notes

- Browse directories and files in a grid; disks can be switched via the header dropdown when multiple disks are configured.
- Context menu actions include Select, Download, Rename, Move, Delete, and Info. Download and Info are functional out of the box. Select posts the chosen path to the parent window. Rename/Move/Delete currently display UI prompts but are not wired to backend operations—extend as needed for your application.
- Asset links (Bootstrap 4, Bootstrap Icons, SweetAlert) are included via CDN; package JS/CSS are served from `public/vendor/lite-lfm/assets` after publishing.

## Updating assets after publishing

If you change the package assets or views, republish them with `--force`:

```bash
php artisan vendor:publish --provider="Pakura\Lfm\LiteLfmServiceProvider" --tag=lite-lfm-assets --force
php artisan vendor:publish --provider="Pakura\Lfm\LiteLfmServiceProvider" --tag=lite-lfm-views --force
```

## License

Lite LFM is open-sourced software licensed under the [MIT license](LICENSE).
