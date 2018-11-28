<template>
	<div
		class="file"
		v-if="file"
	>
		<div class="file__icon-container">
			<icon class="icon" :url="file.url" :type="file.type"></icon>
		</div>
		<div class="name">{{file.name}}</div>
	</div>
</template>

<style scoped>
.file {
	display: flex;
	flex-direction: column;
	align-items: center;
	width: 160px;
	text-overflow: ellipsis;
}

.file__icon-container {
	width: 128px;
	height: 128px;
	display: flex;
	justify-content: center;
	align-items: center;
	margin-bottom: 6px;
}

.name {
	color: white;
	text-shadow: 0px 0px 4px rgba(0, 0, 0, 1), 0px 0px 9px rgba(0, 0, 0, 0.5);
	text-align: center;
	font-size: 0.8em;
	word-break: break-all;
}

.file:hover .icon {
	filter: drop-shadow(0 0 5px var(--accent-color));
}

.file:hover .name {
	text-shadow: 0px 0px 4px var(--accent-color), 0px 0px 9px var(--accent-color);
}
</style>

<script>
import IconComponent from "./icon.vue";
export default {
	components: {
		icon: IconComponent,
	},
	props: ["file"],
};
</script>
