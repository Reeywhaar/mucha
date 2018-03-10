<template>
	<div
		class="post-listing"
		ref="root"
		@dragover="onDragover"
		@drop="onDrop"
	>
		<div class="post-listing__header">
			<h1 class="post-listing__header-heading">Posts</h1>
			<router-link to="/posts/new">New Post</router-link>
		</div>
		<div class="post-listing__filter">
			<input type="text" class="post-listing__filter-input" v-model="filterText" placeholder="Filter">
			<vue-select
				class="post-listing__filter-select"
				:show-labels="false"
				:allow-empty="false"
				v-model="selectedCategory"
				:options="categories"
				:close-on-select="true"
			></vue-select>
			<radio-select class="post-listing__sorting" v-model="sorting" :options="sortings" label="Sort by"></radio-select>
		</div>
		<div class="posts post-listing__posts">
			<router-link class="post" v-for="post in filteredPosts" :to="'/posts/edit/' + post.id" :key="post.id">
				<span class="post__date">{{post.published_at}}</span>
				<h2 class="post__title">{{post.title}} <span class="post__title-status" v-if="post.status === 'draft'">draft</span></h2>
				<div class="post__categories">
					<ul class="flat-list">
						<li class="flat-list__item" v-for="category in post.categories" :key="category">{{category}}</li>
					</ul>
				</div>
				<div class="post__tags">
					<ul class="flat-list">
						<li class="flat-list__item" v-for="tag in post.tags" :key="tag">{{tag}}</li>
					</ul>
				</div>
			</router-link>
		</div>
		<div class="total">Total: {{filteredPosts.length}}</div>
	</div>
</template>

<style scoped>
.flat-list {
	margin: 0;
	padding: 0;
	list-style-image: none;
	list-style-position: inside;
}

.flat-list__item {
	display: inline-block;
}

.flat-list__item:not(:last-child):after {
	content: ", ";
	margin-right: 0.3em;
	display: inline-block;
}

.post-listing__header {
	margin: 20px;
	display: flex;
	justify-content: space-between;
	align-items: center;
}

.post-listing__header-heading {
	margin: 0;
}

.post-listing__filter {
	margin: 20px;
	box-sizing: border-box;
	display: grid;
	grid-gap: 0.2em;
	grid-template-columns: 1fr max-content;
	align-items: center;
	grid-template-areas:
		"filter filter"
		"status sort";
}

.post-listing__filter-input {
	grid-area: filter;
	display: block;
	width: 100%;
	font-size: 1.6em;
}

.post-listing__filter-select {
	grid-area: status;
	font-size: 1em;
}

.post-listing__sorting {
	grid-area: sort;
}

.post-listing__posts:empty::before {
	content: "No Posts";
	margin: 20px;
	font-size: 1.5em;
	font-weight: bold;
}

.post {
	padding: 10px 20px;
	font-size: 90%;
	display: grid;
	grid-template-columns: min-content auto;
	grid-column-gap: 1em;
	grid-template-areas:
		"date title"
		"date categories"
		"date tags";
	color: inherit;
	text-decoration: none;
}

.post:hover {
	background-color: var(--accent-color-highlight);
	color: white;
}

.post__date {
	grid-area: date;
	opacity: 0.6;
	text-align: right;
}

.post__title {
	grid-area: title;
	line-height: 1em;
	margin: 0;
}

.post__title-status {
	font-weight: normal;
	font-size: 0.8em;
	opacity: 0.6;
	vertical-align: middle;
}

.post__categories {
	grid-area: categories;
}

.post__tags {
	grid-area: tags;
	margin-top: 0.2em;
	font-size: 0.8em;
	font-style: italic;
}

.total {
	margin: 20px;
}
</style>

<script>
import VueSelect from "vue-multiselect";
import API from "../../apiWithNotifications.js";
import { pipe } from "../../tools.js";
import RadioSelectComponent from "../radioSelect.vue";

const sortings = {
	title: arr =>
		arr.slice(0).sort((a, b) => {
			const at = a.title;
			const bt = b.title;
			if (at < bt) return -1;
			if (at > bt) return 1;
			return 0;
		}),
	status: arr =>
		arr.slice(0).sort((a, b) => {
			const at = a.status;
			const bt = b.status;
			if (at < bt) return -1;
			if (at > bt) return 1;
			return 0;
		}),
	published: arr =>
		arr.slice(0).sort((a, b) => {
			const at = new Date(a.published_at);
			const bt = new Date(b.published_at);
			if (at < bt) return 1;
			if (at > bt) return -1;
			return 0;
		}),
	created: arr =>
		arr.slice(0).sort((a, b) => {
			const at = new Date(a.created_at);
			const bt = new Date(b.created_at);
			if (at < bt) return 1;
			if (at > bt) return -1;
			return 0;
		}),
	updated: arr =>
		arr.slice(0).sort((a, b) => {
			const at = new Date(a.updated_at);
			const bt = new Date(b.updated_at);
			if (at < bt) return 1;
			if (at > bt) return -1;
			return 0;
		}),
};

export default {
	components: {
		"vue-select": VueSelect,
		"radio-select": RadioSelectComponent,
	},
	data() {
		return {
			filterText: "",
			selectedCategory: "All",
			sorting: "published",
			sortings: Object.keys(sortings),
		};
	},
	computed: {
		posts() {
			return this.$store.state.posts;
		},
		filteredPosts() {
			let posts = this.posts;
			posts = sortings[this.sorting](this.posts);
			if (this.filterText) {
				posts = posts.filter(post => {
					return (
						post.title
							.toLocaleLowerCase()
							.indexOf(this.filterText.toLocaleLowerCase()) > -1
					);
				});
			}
			if (this.selectedCategory !== "All") {
				posts = posts.filter(post => {
					for (let category of post.categories) {
						if (category === this.selectedCategory) {
							return true;
						}
					}
					return false;
				});
			}

			return posts;
		},
		categories() {
			const categories = this.posts
				.map(post => post.categories)
				.reduce((carry, item) => {
					return carry.concat(item);
				}, [])
				.reduce((carry, item) => {
					if (carry.indexOf(item) === -1) {
						carry.push(item);
					}

					return carry;
				}, []);
			const acategories = ["All"].concat(categories);
			return acategories;
		},
	},
	methods: {
		onDragover(e) {
			if (e.dataTransfer.types.indexOf("Files") === -1) return;

			e.preventDefault();
			e.stopPropagation();
			e.dataTransfer.dropEffect = "copy";
		},
		onDrop(e) {
			if (e.dataTransfer.types.indexOf("Files") === -1) return;

			e.preventDefault();
			e.stopPropagation();
			API.createPostFromFiles(...Array.from(e.dataTransfer.files)).then(
				post => {
					this.$router.push({
						path: "/posts/new",
						query: {
							post: JSON.stringify(post),
						},
					});
				}
			);
		},
	},
};
</script>
