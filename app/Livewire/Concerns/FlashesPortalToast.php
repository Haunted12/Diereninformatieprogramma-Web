<?php

namespace App\Livewire\Concerns;

use Flux\Flux;

trait FlashesPortalToast
{
    protected function rememberToast(string $message): void
    {
        session()->flash('portal-toast', $message);
    }

    protected function showRememberedToast(): void
    {
        $message = session('portal-toast');

        if (is_string($message) && $message !== '') {
            Flux::toast($message);
        }
    }
}
