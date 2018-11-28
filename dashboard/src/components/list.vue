<template>
	<ul class="list">
		<li class="list__item" v-for="item in items" @click="onClick(item, $event)" :key="item">{{item}}</li>
	</ul>
</template>

<style scoped>
.list {
	list-style-type: none;
	list-style-position: inside;
	margin: 0;
	padding: 0;
	background: var(--secondary-color);
	box-shadow: 0 0 2px rgba(0, 0, 0, 0.2);
	overflow: scroll;
	border-radius: 0.2em;
}

.list__item {
	display: block;
	cursor: pointer;
	line-height: 1.4em;
	padding: 0.2em 0.4em;
}

.list__item:nth-child(2n + 1) {
	background-color: rgba(0, 0, 0, 0.02);
}

.list__item:hover {
	background-color: var(--accent-color-highlight);
	color: #fff;
}
</style>

<script>
export default {
	props: ["items"],
	methods: {
		onClick(item, event) {
			event.stopPropagation();
			this.$emit("itemSelect", item);
		},
	},
};
</script>
