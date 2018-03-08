<template>
	<div class="user-editor">
		<div class="user-editor__name-form">
			<h3 class="user-editor__heading user-editor__name-title">Username</h3>
			<input class="user-editor__input" type="text" v-model="name" placeholder="Username">
		</div>
		<div class="user-editor__email-form">
			<h3 class="user-editor__heading user-editor__email-title">Email</h3>
			<input class="user-editor__input" type="text" v-model="email" placeholder="Email">
		</div>
		<div class="user-editor__password-form">
			<h3 class="user-editor__heading user-editor__password-label-title">Password</h3>
			<input class="user-editor__input" type="password" v-model="password" placeholder="Password">
			<input class="user-editor__input" type="password" v-model="passwordRepeat" placeholder="Repeat Password">
			<div class="user-editor__password-validate" :style="passwordValidatorStyle"></div>
			<div v-if="validationMessage" class="user-editor__password-validatation-message">{{validationMessage}}</div>
		</div>
		<div class="user-editor__actions">
			<button class="button" :disabled="!formValid" @click="save">Save</button>
		</div>
		<div class="user-editor__api-keys-manager">
			<h3 class="user-editor__heading user-editor__api-keys-title">Api Keys</h3>
			<div
				class="user-editor__api-key"
				v-for="key in api_keys"
				:key="key"
			>
				<input
					type="text"
					class="user-editor__api-key-name"
					:disabled="key.description === $config.reservedApiKey"
					:value="key.description"
					@keydown.13="changeApiKeyDescription($event, key)"
					placeholder="key description"
					title="key description"
				/>
				<button class="button button-small" @click="copyToken(key)">copy</button>
				<button class="button button-small" @click="regenerateApiKey(key)">regenerate</button>
				<hold-button
					class="button button-small button-remove"
					:disabled="key.description === $config.reservedApiKey"
					@confirm="revokeApiKey(key)"
				>revoke</hold-button>
			</div>
			<div
				class="user-editor__new-api-key"
			>
				<input
					type="text"
					class="user-editor__api-key-name"
					v-model="newApiKey"
					title="new api key"
					placeholder="new api key"
					@keydown.13="createApiKey"
				/>
				<button class="button button-small" @click="createApiKey">create</button>
			</div>
		</div>
	</div>
</template>

<style scoped>
.user-editor {
	padding: 20px;
	display: grid;
	grid-template-columns: auto;
	grid-auto-rows: min-content;
	grid-gap: 1.5rem 0.5rem;
}

.user-editor__heading {
	margin: 0em;
	margin-bottom: 0.1rem;
}

.user-editor__password-validate {
	height: 4px;
}

.user-editor__password-validatation-message {
	margin-top: 0.2em;
	opacity: 0.6;
	padding: 0.3em;
}

.user-editor__input {
	display: block;
	width: 100%;
	font-size: 1em;
}

.user-editor__input + .user-editor__input {
	margin-top: 0.2em;
}

.user-editor__api-key,
.user-editor__new-api-key {
	display: flex;
	flex-direction: row;
	margin-bottom: 0.2rem;
	width: 35rem;
}

.user-editor__api-key button,
.user-editor__new-api-key button {
	margin-left: 0.2rem;
}

.user-editor__api-key-name {
	flex: 1;
}
</style>

<script>
import { copyToClipboard, findWithProp } from "../tools.js";
import { notifySuccess, notifyError, notify } from "../bus.js";
import HoldButtonComponent from "./holdbutton.vue";
export default {
	components: {
		"hold-button": HoldButtonComponent,
	},
	inject: ["$config"],
	data() {
		return {
			name: this.$store.state.user.name,
			email: this.$store.state.user.email,
			password: "",
			passwordRepeat: "",
			newApiKey: "",
		};
	},
	computed: {
		validationMessage() {
			if (!this.password && !this.passwordRepeat) return "";
			if (this.password.length < 5)
				return "Password must be at least 5 characters long";
			if (this.password !== this.passwordRepeat)
				return "Passwords doesn't match";

			return "";
		},
		passwordValid() {
			return this.validationMessage === "";
		},
		passwordValidatorStyle() {
			return {
				backgroundColor: this.passwordValid ? "green" : "red",
			};
		},
		formValid() {
			if (
				this.name === this.$store.state.user.name &&
				this.email === this.$store.state.user.email
			) {
				return this.passwordValid;
			}

			return (
				this.passwordValid &&
				this.name &&
				this.email &&
				!(
					this.name === this.$store.state.user.name &&
					this.email === this.$store.state.user.email
				)
			);
		},

		api_keys() {
			return this.$store.state.user.api_keys;
		},
	},
	methods: {
		save() {
			const data = {
				id: this.$store.state.user.id,
				uid: this.$store.state.user.uid,
				name: this.name,
				email: this.email,
			};
			if (this.password) {
				data.password = this.password;
			}
			this.$store
				.dispatch("save user", {
					user: data,
				})
				.then(() => {
					notifySuccess({ title: "User updated!" });
				})
				.catch(notifyError);
		},
		async createApiKey(event) {
			try {
				await this.$store.dispatch("api key create", {
					description: this.newApiKey,
				});
				notify({
					text: `“${this.newApiKey}” key created`,
				});
				this.newApiKey = "";
			} catch (e) {
				notifyError(e);
			}
		},
		async changeApiKeyDescription(event, key) {
			try {
				await this.$store.dispatch("api key change description", {
					id: key.id,
					description: event.target.value,
				});
				const newDesc = findWithProp(this.api_keys, "id", key.id);
				notify({
					text: `“${key.description}” changed to “${newDesc.description}”`,
				});
			} catch (e) {
				notifyError(e);
			}
		},
		async regenerateApiKey(key) {
			try {
				await this.$store.dispatch("api key regenerate", { id: key.id });
				notify({
					text: `“${key.description}” regenerated`,
				});
			} catch (e) {
				notifyError(e);
			}
		},
		async revokeApiKey(key) {
			try {
				await this.$store.dispatch("api key revoke", { id: key.id });
				notify({
					text: `“${key.description}” revoked`,
				});
			} catch (e) {
				notifyError(e);
			}
		},
		copyToken(key) {
			copyToClipboard(key.token);
			notify({
				text: `“${key.description}” token copied to clipboard`,
			});
		},
	},
};
</script>
