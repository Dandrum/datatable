<?php

declare(strict_types=1);

namespace Dandrum\Datatable\Views;

use Dandrum\Datatable\Errors\NotPossibleException;

class ActionColumn extends Column
{
    protected ?string $type = 'actions';

    private ?string $viewRoute;

    private ?string $viewPermission;

    private ?string $editRoute;

    private ?string $editPermission;

    private ?string $deleteRoute;

    private ?string $deletePermission;

    private ?string $toggleRoute;

    private ?string $toggleField;

    private ?string $togglePermission;

    private ?string $dispatchEvent;

    private ?string $dispatchIcon;

    private ?string $dispatchPermission;

    private ?string $copyField;

    public static function make(string $title, ?string $field = null): ActionColumn
    {
        return new static($title, $field);
    }

    public function viewRoute(string $route, ?string $permission): self
    {
        $this->viewRoute = $route;
        $this->viewPermission = $permission;

        return $this;
    }

    public function editRoute(string $route, ?string $permission): self
    {
        $this->editRoute = $route;
        $this->editPermission = $permission;

        return $this;
    }

    public function deleteRoute(string $route, ?string $permission): self
    {
        $this->deleteRoute = $route;
        $this->deletePermission = $permission;

        return $this;
    }

    public function getViewRoute(): ?string
    {
        return $this->viewRoute ?? null;
    }

    public function getViewPermission(): ?string
    {
        return $this->viewPermission ?? null;
    }

    public function getEditRoute(): ?string
    {
        return $this->editRoute ?? null;
    }

    public function getEditPermission(): ?string
    {
        return $this->editPermission ?? null;
    }

    public function getDeleteRoute(): ?string
    {
        return $this->deleteRoute ?? null;
    }

    public function getDeletePermission(): ?string
    {
        return $this->deletePermission ?? null;
    }

    /**
     * Adds a row action that flips a boolean field via a single route (e.g. archive/unarchive).
     * The row's current value of $field decides the icon/label shown.
     */
    public function toggleRoute(string $route, string $field, ?string $permission): self
    {
        $this->toggleRoute = $route;
        $this->toggleField = $field;
        $this->togglePermission = $permission;

        return $this;
    }

    public function getToggleRoute(): ?string
    {
        return $this->toggleRoute ?? null;
    }

    public function getToggleField(): ?string
    {
        return $this->toggleField ?? null;
    }

    public function getTogglePermission(): ?string
    {
        return $this->togglePermission ?? null;
    }

    /**
     * Adds a row action that dispatches a Livewire browser event (with the row's id as payload)
     * instead of hitting a route — for talking to a sibling Livewire component on the same page.
     */
    public function dispatchAction(string $event, string $icon, ?string $permission = null): self
    {
        $this->dispatchEvent = $event;
        $this->dispatchIcon = $icon;
        $this->dispatchPermission = $permission;

        return $this;
    }

    public function getDispatchEvent(): ?string
    {
        return $this->dispatchEvent ?? null;
    }

    public function getDispatchIcon(): ?string
    {
        return $this->dispatchIcon ?? null;
    }

    public function getDispatchPermission(): ?string
    {
        return $this->dispatchPermission ?? null;
    }

    /**
     * Adds a row action that copies the row's $field value to the clipboard client-side —
     * no route, no server round-trip.
     */
    public function copyField(string $field): self
    {
        $this->copyField = $field;

        return $this;
    }

    public function getCopyField(): ?string
    {
        return $this->copyField ?? null;
    }

    public function searchable(): self
    {
        throw new NotPossibleException('Cannot search date column');
    }
}
