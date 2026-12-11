@props(['value' => 0])
<span class="num">{{ ((int) $value < 0 ? '-' : '') }}Rp{{ number_format(abs((int) $value), 0, ',', '.') }}</span>
