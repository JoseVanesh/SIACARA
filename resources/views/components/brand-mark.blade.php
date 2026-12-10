@props(['size' => 'w-9 h-9'])

<span {{ $attributes->merge(['class' => "inline-flex items-center justify-center rounded-lg bg-ink text-white $size"]) }}>
    <span class="mark" data-mark="dots" aria-hidden="true" style="width:55%;height:55%;background:currentColor;-webkit-mask:url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22%3E%3Ccircle cx=%227%22 cy=%227%22 r=%222.6%22/%3E%3Ccircle cx=%2217%22 cy=%227%22 r=%222.6%22/%3E%3Ccircle cx=%227%22 cy=%2217%22 r=%222.6%22/%3E%3Ccircle cx=%2217%22 cy=%2217%22 r=%222.6%22/%3E%3C/svg%3E') center/contain no-repeat;mask:url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22%3E%3Ccircle cx=%227%22 cy=%227%22 r=%222.6%22/%3E%3Ccircle cx=%2217%22 cy=%227%22 r=%222.6%22/%3E%3Ccircle cx=%227%22 cy=%2217%22 r=%222.6%22/%3E%3Ccircle cx=%2217%22 cy=%2217%22 r=%222.6%22/%3E%3C/svg%3E') center/contain no-repeat"></span>
</span>
