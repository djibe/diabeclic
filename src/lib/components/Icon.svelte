<script lang="ts">
	import { icons, type IconName } from '#lib/icons.ts';

	let {
		name,
		size = 24,
		class: className = '',
		label
	}: { name: IconName; size?: number; class?: string; label?: string } = $props();
</script>

<svg
	class="icon {className}"
	width={size}
	height={size}
	viewBox="0 0 24 24"
	fill="none"
	stroke="currentColor"
	stroke-width="1.9"
	stroke-linecap="round"
	stroke-linejoin="round"
	role={label ? 'img' : undefined}
	aria-label={label}
	aria-hidden={label ? undefined : 'true'}
>
	{@html icons[name]}
</svg>
