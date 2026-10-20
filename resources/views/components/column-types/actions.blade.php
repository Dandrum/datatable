@props(['column', 'value', 'data'])

<div class="flex space-x-1 align-content-center">
    @if($column->getViewRoute())
        @if($column->getViewPermissioN())
            @can($column->getViewPermissioN())
            @endif
            <a href="{{ route($column->getViewRoute(), $value) }}">
                <x-button class="bg-green-600" type="link">
                    <i class="fa-solid fa-eye"></i>
                </x-button>
            </a>
            @if($column->getViewPermissioN())
            @endcan
        @endif
    @endif

    @if($column->getEditRoute())
        @if($column->getEditPermission())
            @can($column->getEditPermission())
            @endif
            <a href="{{ route($column->getEditRoute(), $value) }}">
                <x-button type="link">
                    <i class="fa-solid fa-pen-to-square"></i>
                </x-button>
            </a>
            @if($column->getEditPermission())
            @endcan
        @endif
    @endif

    @if($column->getDispatchEvent())
        @if($column->getDispatchPermission())
            @can($column->getDispatchPermission())
            @endif
            <x-button
                type="button"
                wire:click="$dispatch('{{ $column->getDispatchEvent() }}', { linkId: {{ (int) $value }} })"
                class="bg-blue-600"
            >
                <i class="fa-solid {{ $column->getDispatchIcon() }}"></i>
            </x-button>
            @if($column->getDispatchPermission())
            @endcan
        @endif
    @endif

    @if($column->getCopyField())
        <div x-data="{ copied: false }">
            <x-button
                type="button"
                @click="navigator.clipboard.writeText(@js(data_get($data, $column->getCopyField()))); copied = true; setTimeout(() => copied = false, 2000)"
                class="bg-gray-500"
            >
                <i class="fa-solid fa-copy" x-show="!copied"></i>
                <i class="fa-solid fa-check" x-show="copied" style="display: none"></i>
            </x-button>
        </div>
    @endif

    @if($column->getToggleRoute())
        @php($toggled = (bool) data_get($data, $column->getToggleField()))
        @if($column->getTogglePermission())
            @can($column->getTogglePermission())
            @endif
            <form method="POST" action="{{ route($column->getToggleRoute(), $value) }}" style="display: inline">
                {{ csrf_field() }}
                {{ method_field('PATCH') }}
                <x-button type="submit" class="bg-yellow-600">
                    <i class="fa-solid {{ $toggled ? 'fa-box-open' : 'fa-box-archive' }}"></i>
                </x-button>
            </form>
            @if($column->getTogglePermission())
            @endcan
        @endif
    @endif

    @if($column->getDeleteRoute())
        @if($column->getDeletePermission())
            @can($column->getDeletePermission())
            @endif
            <form
                method="POST"
                action="{{ route($column->getDeleteRoute(), $value) }}"
                style="display: inline"
                onclick="return confirm('Are you sure?')"
            >
                {{ csrf_field() }}
                {{ method_field('DELETE') }}
                <x-danger-button type="submit">
                    <i class="fa-solid fa-trash"></i>
                </x-danger-button>
            </form>
            @if($column->getDeletePermission())
            @endcan
        @endif
    @endif
</div>
