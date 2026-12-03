<?php

namespace EnesEkinci\ConfirmModal\Livewire;

use Illuminate\Contracts\View\View;
use InvalidArgumentException;
use Livewire\Attributes\On;
use Livewire\Component;

class ConfirmHost extends Component
{
    public bool $open = false;

    public string $title = '';

    public string $message = '';

    public string $confirmText = '';

    public string $cancelText = '';

    public string $event = '';

    /** @var array<string, mixed> */
    public array $payload = [];

    public string $tone = 'danger';

    /**
     * The event to fire once confirmed is given as `then` or `event`.
     *
     * Use `then` from PHP: Livewire's signature is dispatch($event, ...$params), so
     * `$this->dispatch('confirm', event: ...)` fails with "Named parameter $event
     * overwrites previous argument". `event` keeps working from Blade/JS
     * ($dispatch('confirm', { event: ... })) and as a positional argument.
     *
     * @param  array<array-key, mixed>  $payload
     */
    #[On('confirm')]
    public function openConfirm(
        string $message,
        string $event = '',
        string $title = '',
        string $confirmText = '',
        string $cancelText = '',
        string $tone = 'danger',
        array $payload = [],
        string $then = '',
    ): void {
        $event = $event !== '' ? $event : $then;

        if ($event === '') {
            throw new InvalidArgumentException(
                'confirm-modal: no event to fire on confirm. Pass `then:` from PHP or `event:` from Blade/JS.'
            );
        }

        $this->title = $title !== '' ? $title : __('confirm-modal::messages.title');
        $this->message = $message;
        $this->event = $event;
        $this->payload = $payload;
        $this->tone = in_array($tone, ['danger', 'primary'], true) ? $tone : 'danger';
        $this->confirmText = $confirmText !== '' ? $confirmText : __('confirm-modal::messages.confirm');
        $this->cancelText = $cancelText !== '' ? $cancelText : __('confirm-modal::messages.cancel');
        $this->open = true;
    }

    public function cancel(): void
    {
        $this->resetState();
    }

    public function confirm(): void
    {
        $event = $this->event;
        $payload = $this->payload;
        $this->resetState();

        if ($event !== '') {
            // Named params: Alpine payload { id: 1 } → delete-note(id: 1)
            $this->dispatch($event, ...$payload);
        }
    }

    protected function resetState(): void
    {
        $this->open = false;
        $this->title = '';
        $this->message = '';
        $this->confirmText = '';
        $this->cancelText = '';
        $this->event = '';
        $this->payload = [];
        $this->tone = 'danger';
    }

    public function render(): View
    {
        return view('confirm-modal::livewire.host');
    }
}
