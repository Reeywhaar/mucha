<template>
	<div class="progress-view" v-show="itemList.length > 0">
		<div class="progress-view__item" v-for="item in itemList" :key="item.name">
			<div class="progress-view__title">{{item.name}}</div>
			<v-progress :complete="item.progress"></v-progress>
		</div>
	</div>
</template>

<style scoped>
.progress-view__title {
	font-size: 0.8rem;
}

.progress-view__item + .progress-view__item {
	margin-top: 10px;
}
</style>

<script>
import ProgressComponent from "../progress.vue";
export default {
	props: ["items"],
	components: {
		"v-progress": ProgressComponent,
	},
	computed: {
		itemList() {
			if (!this.items) {
				return [];
			}
			const out = Object.entries(this.items).map(item => {
				return {
					name: item[0],
					progress: item[1],
				};
			});
			return out;
		},
	},
	methods: {
		setItem(item, progress) {
			if (!this.items || typeof this.items !== "object") {
				this.items = {};
			}
			this.$set(this.items, item, progress);
		},
	},
};
</script>
