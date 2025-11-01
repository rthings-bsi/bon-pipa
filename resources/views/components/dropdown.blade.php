@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-2'])

@php
switch ($align) {
    case 'left':
        $alignmentClasses = 'origin-top-left left-0';
        break;
    case 'top':
        $alignmentClasses = 'origin-top';
        break;
    case 'right':
    default:
        $alignmentClasses = 'origin-top-right right-0';
        break;
}

switch ($width) {
    case '48':
        $widthClasses = 'w-48';
        break;
    case '64':
        $widthClasses = 'w-64';
        break;
    default:
        $widthClasses = 'w-48';
        break;
}
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <div @click="open = ! open" class="cursor-pointer">
        {{ $trigger }}
    </div>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="absolute z-50 mt-3 {{ $widthClasses }} {{ $alignmentClasses }}"
         style="display: none;"
         @click="open = false">

        <div class="bg-white/90 backdrop-blur-xl rounded-2xl shadow-2xl shadow-stone-500/10 border border-white/20 overflow-hidden {{ $contentClasses }}">
            <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-amber-200 to-transparent"></div>
            {{ $content }}
        </div>
    </div>
</div>
<style>
    .dropdown-modern {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: 1px solid rgba(206, 212, 218, 0.3);
        backdrop-filter: blur(10px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    .dropdown-trigger {
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border: 1px solid rgba(206, 212, 218, 0.2);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 12px 20px;
        border-radius: 12px;
        font-weight: 500;
        color: #495057;
        cursor: pointer;
    }

    .dropdown-trigger:hover {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-color: rgba(206, 212, 218, 0.4);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .dropdown-content {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(206, 212, 218, 0.2);
        border-radius: 16px;
        padding: 8px;
    }

    .dropdown-item {
        padding: 12px 16px;
        border-radius: 8px;
        transition: all 0.2s ease;
        color: #495057;
        font-weight: 400;
        cursor: pointer;
    }

    .dropdown-item:hover {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        color: #212529;
        transform: translateX(4px);
    }

    .soft-luxury-gradient {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .glass-effect {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
</style>
