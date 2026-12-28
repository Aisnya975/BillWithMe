@props(['nama'])
<span {{ $attributes->class(['avatar', 'av-'.(crc32($nama) % 5)]) }} aria-hidden="true">{{ mb_substr($nama, 0, 2) }}</span>
