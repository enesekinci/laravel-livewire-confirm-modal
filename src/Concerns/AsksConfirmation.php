<?php

namespace EnesEkinci\ConfirmModal\Concerns;

/**
 * Shortcut for opening the confirm dialog from a Livewire component.
 *
 *     use AsksConfirmation;
 *
 *     public function delete(int $id): void
 *     {
 *         $this->askConfirm('Bu kayıt silinsin mi?', 'delete-confirmed', ['id' => $id]);
 *     }
 *
 *     #[On('delete-confirmed')]
 *     public function deleteConfirmed(int $id): void { ... }
 */
trait AsksConfirmation
{
    /**
     * Opens the confirm dialog; once confirmed, $event is dispatched with $payload.
     *
     * @param  array<array-key, mixed>  $payload
     * @param  'danger'|'primary'  $tone
     */
    protected function askConfirm(
        string $message,
        string $event,
        array $payload = [],
        string $title = '',
        string $confirmText = '',
        string $cancelText = '',
        string $tone = 'danger',
    ): void {
        $this->dispatch(
            'confirm',
            message: $message,
            then: $event,
            payload: $payload,
            title: $title,
            confirmText: $confirmText,
            cancelText: $cancelText,
            tone: $tone,
        );
    }
}
