# Laravel Livewire Confirm Modal

Destructive-action confirm dialog for Livewire.

## Install

```bash
composer require enesekinci/laravel-livewire-confirm-modal:^1.0
```

Layout:

```blade
<livewire:confirm-modal />
```

## Usage

In a Livewire page:

```php
// Ask for confirmation
$this->dispatch('confirm',
    message: 'Bu kayıt silinsin mi?',
    then: 'delete-confirmed',
    payload: ['id' => $id],
);

#[On('delete-confirmed')]
public function deleteConfirmed(int $id): void
{
    // delete...
}
```

> From PHP, name the event `then`, not `event`. Livewire's signature is
> `dispatch($event, ...$params)`, so `event: '...'` fails with
> "Named parameter $event overwrites previous argument".

Or use the trait:

```php
use EnesEkinci\ConfirmModal\Concerns\AsksConfirmation;

class Posts extends Component
{
    use AsksConfirmation;

    public function delete(int $id): void
    {
        $this->askConfirm('Bu kayıt silinsin mi?', 'delete-confirmed', ['id' => $id]);
    }
}
```

Optional parameters (both ways): `title`, `confirmText`, `cancelText`, `tone` (`danger` | `primary`).

From Blade (`event` and `then` both work here):

```blade
<button
    type="button"
    wire:click="$dispatch('confirm', { message: 'Silinsin mi?', event: 'delete-confirmed', payload: { id: {{ $id }} } })"
>
    Sil
</button>
```

## License

MIT
