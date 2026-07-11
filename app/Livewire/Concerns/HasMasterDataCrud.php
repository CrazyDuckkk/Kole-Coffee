<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Str;

trait HasMasterDataCrud
{
    public int $editingId = 0;
    public int $deletingId = 0;
    public string $search = '';
    public bool $showModal = false;
    public bool $showDelete = false;

    abstract public function resetForm(): void;

    abstract public function loadForEdit(int $id): void;

    abstract public function getModel();

    public function generateSlug(string $value): string
    {
        return Str::slug($value);
    }

    public function updatedSearch(): void
    {
        $this->runLivewireMethod('resetPage');
    }

    public function openCreate(): void
    {
        $this->clearLivewireValidationState();

        $this->editingId = 0;
        $this->deletingId = 0;
        $this->resetForm();

        $this->showModal = true;
        $this->showDelete = false;
    }

    public function openEdit(int $id): void
    {
        $this->clearLivewireValidationState();

        $this->editingId = $id;
        $this->deletingId = 0;
        $this->loadForEdit($id);

        $this->showModal = true;
        $this->showDelete = false;
    }

    public function confirmDelete(int $id): void
    {
        $this->editingId = 0;
        $this->deletingId = $id;

        $this->showModal = false;
        $this->showDelete = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->showDelete = false;
        $this->editingId = 0;
        $this->deletingId = 0;

        $this->clearLivewireValidationState();
        $this->resetForm();
    }

    public function toggleActive(int $id): void
    {
        /** @var \Illuminate\Database\Eloquent\Model $model */
        $model = $this->getModel();

        $record = $model->newQuery()->findOrFail($id);

        if (! array_key_exists('is_active', $record->getAttributes())) {
            $this->notify('warning', 'Data ini belum memiliki kolom status aktif/nonaktif.');
            return;
        }

        $record->update([
            'is_active' => ! (bool) $record->is_active,
        ]);

        $this->notify('success', 'Status data berhasil diubah.');
    }

    private function clearLivewireValidationState(): void
    {
        $this->runLivewireMethod('resetValidation');
        $this->runLivewireMethod('resetErrorBag');
    }

    private function notify(string $type, string $message): void
    {
        if (! method_exists($this, 'dispatch')) {
            return;
        }

        $this->{'dispatch'}('notify', [
            'type' => $type,
            'message' => $message,
        ]);
    }

    private function runLivewireMethod(string $method): void
    {
        if (! method_exists($this, $method)) {
            return;
        }

        $this->{$method}();
    }
}