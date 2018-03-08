import {
	pipe,
	flatten,
	selectUnique,
	findWithProp,
	findIndex,
} from "./tools.js";
import Api from "./api.js";

export default function getStore(state) {
	return {
		state,
		getters: {
			tags: state => {
				return pipe(state.posts.map(post => post.tags), flatten, selectUnique);
			},
			categories: state => {
				return pipe(
					state.posts.map(post => post.categories),
					flatten,
					selectUnique
				);
			},
		},
		mutations: {
			"save post": (state, { post }) => {
				const index = findIndex(t => t.id === post.id, state.posts);
				if (index === null) {
					state.posts.unshift(post);
				} else {
					state.posts[index] = post;
				}
			},
			"sort posts": state => {
				state.posts.sort((a, b) => {
					const at = new Date(a.published_at);
					const bt = new Date(b.published_at);
					if (at < bt) return 1;
					if (at > bt) return -1;
					return 0;
				});
			},
			"remove post": (state, { id }) => {
				const index = findIndex(post => post.id === id, state.posts);
				if (index === null) {
					return;
				}
				state.posts.splice(index, 1);
			},
			"save user": (state, { user }) => {
				state.user = Object.assign({}, state.user, {
					name: user.name,
					email: user.email,
				});
			},
			"change preset": (state, { type, preset }) => {
				state.preferences["field_presets"][type] = preset;
			},
			"change tags": (state, { tags }) => {
				const tagsDiff = state.tags.map((item, index) => {
					return {
						old: item.name,
						new: tags[index].name,
					};
				});
				state.tags = tags;
				const chPosts = state.posts.map(post => {
					post.tags = post.tags.map(tag => {
						for (let diff of tagsDiff) {
							if (tag === diff.old) return diff.new;
						}
						return tag;
					});
					return post;
				});
				state.posts = chPosts;
			},
			"change categories": (state, { categories }) => {
				const categoriesDiff = state.categories.map((item, index) => {
					return {
						old: item.name,
						new: categories[index].name,
					};
				});
				state.categories = categories;
				const chPosts = state.posts.map(post => {
					post.categories = post.categories.map(category => {
						for (let diff of categoriesDiff) {
							if (category === diff.old) return diff.new;
						}
						return category;
					});
					return post;
				});
				state.posts = chPosts;
			},
			"api keys update": (state, { keys }) => {
				state.user.api_keys = keys;
			},
		},
		actions: {
			"save post": ({ commit }, { post }) => {
				return Api.savePost(post).then(savedPost => {
					commit("save post", { post: savedPost || post });
					commit("sort posts");
					return savedPost || post;
				});
			},
			"remove post": ({ commit }, { id }) => {
				return Api.removePost(id).then(() => {
					commit("remove post", { id });
				});
			},
			"save user": ({ commit }, { user }) => {
				return Api.saveUser(user).then(() => {
					commit("save user", { user });
				});
			},
			"change preset": async function({ commit }, { type, preset }) {
				await Api.savePostPartPreset(type, preset);
				commit("change preset", { type, preset });
				return;
			},
			"change tags": async function({ commit, state }, { tags }) {
				const updatedTags = await Promise.all(
					tags.map(tag => {
						return Api.updateTag(tag.slug, {
							name: tag.name,
							title: tag.title,
							description: tag.description,
						});
					})
				);
				commit("change tags", { tags: updatedTags });
				return state.tags;
			},
			"change categories": async function({ commit, state }, { categories }) {
				const updatedCategories = await Promise.all(
					categories.map(category => {
						return Api.updateCategory(category.slug, {
							name: category.name,
							title: category.title,
							description: category.description,
						});
					})
				);
				commit("change categories", { categories: updatedCategories });
				return state.categories;
			},

			"api key create": async ({ commit, state }, { description }) => {
				await Api.createApiKey(description);
				const keys = await Api.listApiKeys();
				commit("api keys update", { keys });
			},
			"api key regenerate": async ({ commit, state }, { id }) => {
				await Api.regenerateApiKey(id);
				const keys = await Api.listApiKeys();
				commit("api keys update", { keys });
			},
			"api key change description": async (
				{ commit, state },
				{ id, description }
			) => {
				await Api.changeApiKeyDesctiption(id, description);
				const keys = await Api.listApiKeys();
				commit("api keys update", { keys });
			},
			"api key revoke": async ({ commit, state }, { id }) => {
				await Api.removeApiKey(id);
				const keys = await Api.listApiKeys();
				commit("api keys update", { keys });
			},
		},
	};
}
