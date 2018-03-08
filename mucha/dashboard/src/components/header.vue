<template>
	<header class="header">
		<div class="brand">
			<a class="header__link" :href="brand.href">
				<h1 class="brand__heading">
					{{brand.name}}
				</h1>
			</a>
		</div>
		<div class="links header__links">
			<ul class="flat-list">
				<li class="flat-list__item" v-for="link in links" :key="link.href">
					<router-link class="header__link" :to="link.href">{{link.name}}</router-link>
				</li>
			</ul>
		</div>
		<div class="user">
			<router-link class="header__link user__link" to="/user/edit">
				<span class="user__icon">👤</span>{{user.name}}
			</router-link>
			<a class="header__link user__logout" href="/users/logout">
				Log Out
			</a>
		</div>
	</header>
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

.flat-list__item + .flat-list__item {
	margin-left: 0.5em;
}

.header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 10px 20px;
	background-color: hsl(200, 10%, 30%);
}

.header__link {
	color: white;
	text-decoration: none;
}

.header__link:hover {
	text-decoration: underline;
}

.header__links {
	flex: 1;
	margin-left: 1em;
}

.brand__heading {
	line-height: 100%;
	margin: 0;
	font-size: 100%;
	text-transform: uppercase;
}

.user__link {
	margin-right: 0.5em;
}

.user__icon {
	margin-right: 0.1em;
	display: inline-block;
}
</style>

<script>
import { mapState } from "vuex";
export default {
	computed: mapState(["brand", "links", "user"]),
};
</script>
