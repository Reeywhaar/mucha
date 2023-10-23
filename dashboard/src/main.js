import "core-js";

import Api from "./api.js";
import AppComponent from "./components/app.vue";
import Vue from "vue/dist/vue.min.js";
import VueRouter from "vue-router";
import Vuex from "vuex";
import { parallel } from "./tools.js";
import getStore from "./getStore.js";

import RouterOutletComponent from "./components/routerOutlet.vue";
import PostListingComponent from "./components/post/listing.vue";
import EditPostComponent from "./components/post/edit.vue";
import TaxonomyEditorComponent from "./components/taxonomyEditor.vue";
import FileBrowserComponent from "./components/files/listingRouted.vue";
import UserComponent from "./components/user.vue";
import NotFoundComponent from "./components/notFound.vue";

async function main() {
  try {
    await Api.getConfig();
  } catch (e) {
    if (e.message === "Unauthorized") {
      new Vue({
        el: ".app",
        template: `
					<div style="padding: 2em;">
						<h1>Unauthorized</h1>
						<a href="/users/logout">Log Out</a>
					</div>
				`
      });
    } else {
      new Vue({
        el: ".app",
        template: `
					<div style="padding: 2em;">
						<h1>Error</h1>
						<p>Read log</p>
					</div>
				`
      });
    }
    console.error(e);
    return;
  }

  Vue.use(VueRouter);
  Vue.use(Vuex);

  const [posts, user, preferences, tags, categories] = await parallel(
    Api.getUserPosts(),
    Api.getUser(),
    Api.getPreferences(),
    Api.getTags(),
    Api.getCategories()
  );

  const store = new Vuex.Store(
    getStore(
      {
        posts,
        user,
        preferences,
        tags,
        categories,
        brand: {
          name: location.host,
          href: "/"
        },
        links: [
          {
            name: "Posts",
            href: "/posts"
          },
          {
            name: "Labelling",
            href: "/labelling"
          },
          {
            name: "Files",
            href: "/files"
          }
        ]
      },
      t => app.notify(t)
    )
  );

  const routes = [
    { path: "/", redirect: "/posts" },
    {
      path: "/posts",
      component: RouterOutletComponent,
      title: "Posts",
      children: [
        {
          path: "",
          component: PostListingComponent
        },
        {
          path: "new",
          component: EditPostComponent,
          props: {
            id: null
          }
        },
        {
          path: "edit/:id",
          component: EditPostComponent,
          props: route => {
            return {
              id: parseInt(route.params.id, 10)
            };
          }
        }
      ]
    },
    { path: "/labelling", component: TaxonomyEditorComponent },
    { path: "/user/edit", component: UserComponent },
    { path: "/files", component: FileBrowserComponent },
    { path: "*", component: NotFoundComponent }
  ];

  const router = new VueRouter({
    mode: "history",
    base: "/dashboard",
    routes: routes,
    scrollBehavior(to, from, savedPosition) {
      return savedPosition ? savedPosition : { x: 0, y: 0 };
    }
  });

  const app = new Vue({
    router,
    store,
    el: ".app",
    template: `
			<app ref="app"></app>
		`,
    components: {
      app: AppComponent
    },
    methods: {
      notify(notification) {
        this.$refs.app.notify(notification);
      }
    }
  });
}

main().catch(e => {
  console.error(e);
});
