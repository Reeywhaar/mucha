"use strict";
import {
  clone,
  pipe,
  readFile,
  toTitleCase,
  substrUntil,
  sluggify,
  retry,
  getCookies,
  memoize,
} from "./tools.js";
import CDate from "./date.js";
import Config from "./config.js";

export default class API {
  static apiKey = () => "BEARER " + getCookies().AUTH;
  static ajaxHeaders = () => ({
    Authorization: API.apiKey(),
    Accept: "application/json",
    "Content-Type": "application/json",
  });

  static postParts = {
    img: {
      name: "Image",
      dummy: () => ({
        type: "img",
        src: "",
        title: "",
        alt: "",
        custom: [],
      }),
    },
    text: {
      name: "Text",
      dummy: () => ({
        type: "text",
        text: "",
        custom: [],
      }),
    },
    embed: {
      name: "Embed",
      dummy: () => ({
        type: "embed",
        src: "",
        custom: [],
      }),
    },
    separator: {
      name: "Separator",
      dummy: () => ({
        type: "separator",
        height: 100,
        custom: [],
      }),
    },
  };

  static async createPartFromFile(file) {
    if (Config.isTextMime(file.type)) {
      const dummy = API.postParts.text.dummy();
      dummy.text = await readFile(file);
      return dummy;
    }

    if (Config.isImageMime(file.type)) {
      const uploaded = await API.upload(
        file,
        (await API.getConfig())["image_path"],
        () => {}
      );
      const dummy = API.postParts.img.dummy();
      dummy.title = pipe(
        uploaded.name,
        substrUntil.bind(null, "."),
        (str) => str.split("-").join(" "),
        toTitleCase
      );
      dummy.src = uploaded.url;
      return dummy;
    }

    throw new Error("File type not supported");
  }

  static async createPostFromFiles(...files) {
    const body = await Promise.all(
      files.map((file) => API.createPartFromFile(file))
    );
    const post = API.createDummyPost([]);
    post.title = pipe(
      files[0].name,
      substrUntil.bind(null, "."),
      (str) => str.split("-").join(" "),
      toTitleCase
    );
    post.slug = sluggify(post.title);
    post.body = body;
    return post;
  }

  static createDummyPost(partTypes) {
    return {
      title: "",
      slug: "",
      categories: ["Front Page"],
      tags: [],
      body: partTypes.map((partType) => {
        return API.postParts[partType].dummy();
      }),
      script: "",
      status: "draft",
      created_at: CDate.now(),
      published_at: CDate.now(),
      meta: [],
    };
  }

  static request(url, options = {}) {
    const defaults = {
      method: "GET",
      credentials: "same-origin",
      headers: this.ajaxHeaders(),
    };
    return fetch(url, Object.assign({}, defaults, options)).then((resp) => {
      if (resp.status < 200 || resp.status >= 300) {
        return resp.text().then((text) => {
          let err = text;
          try {
            const json = JSON.parse(text);
            if ("error" in json) {
              err = json.message;
            }
          } catch (e) {}
          throw new Error(err);
        });
      }
      return resp;
    });
  }

  static requestJson(url, options = {}) {
    return API.request(url, options).then((resp) => {
      if (resp.status === 204) {
        return null;
      }

      return resp.json();
    });
  }

  static stripPost(post) {
    const postb = clone(post);
    postb.categories = postb.categories.map((cat) => cat.name);
    postb.tags = postb.tags.map((tag) => tag.name);
    delete postb.user;
    delete postb["user_id"];
    return postb;
  }

  static stripPosts(posts) {
    return posts.map(API.stripPost);
  }

  static getConfig = memoize(async () => {
    return await API.requestJson("/api/config");
  });

  static async getUser() {
    const user = await API.requestJson("/api/users");
    const api_keys = await API.listApiKeys();
    user.api_keys = api_keys;
    return user;
  }

  static async saveUser(user) {
    return await API.requestJson("/api/users", {
      method: "PUT",
      body: JSON.stringify(user),
    });
  }

  static async getPosts() {
    return pipe(await API.requestJson("/api/posts"), API.stripPosts);
  }

  static async getUserPosts() {
    return pipe(await API.requestJson("/api/users/posts"), API.stripPosts);
  }

  static async savePost(post) {
    let req;
    if (post.id) {
      req = API.requestJson(`/api/posts/${post.id}`, {
        method: "PUT",
        body: JSON.stringify({ post }),
      });
    } else {
      req = API.requestJson(`/api/posts`, {
        method: "POST",
        body: JSON.stringify({ post }),
      });
    }
    return req.then((post) => {
      if (!post) {
        return;
      }
      return API.stripPost(post);
    });
  }

  static previewPost(post) {
    const form = document.createElement("form");
    form.style.display = "none";
    form.target = "_blank";
    form.method = "POST";
    form.action = "/dashboard/posts/preview";

    const csrfToken = document.createElement("input");
    csrfToken.type = "text";
    csrfToken.name = "_token";
    csrfToken.value = this.csrfToken();

    const input = document.createElement("input");
    input.type = "text";
    input.name = "post";
    input.value = JSON.stringify(post);

    form.appendChild(csrfToken);
    form.appendChild(input);
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
  }

  static async removePost(id) {
    return await API.requestJson(`/api/posts/${id}`, {
      method: "DELETE",
    });
  }

  static async getPreferences() {
    return await API.requestJson("/api/preferences");
  }

  static async setPreference(key, value) {
    return await API.requestJson("/api/preferences", {
      method: "PUT",
      body: JSON.stringify({ key, value }),
    });
  }

  static async savePostPartPreset(type, preset) {
    return await API.setPreference(`field_presets.${type}`, preset);
  }

  static async getDirectory(directory) {
    return await API.requestJson(
      `/api/directory?dir=${encodeURIComponent(directory)}`
    );
  }

  static async createDirectory(url) {
    return await API.requestJson(`/api/directory`, {
      method: "POST",
      body: JSON.stringify({
        dir: url,
      }),
    });
  }

  static async removeDirectory(url) {
    return await API.requestJson(`/api/directory`, {
      method: "DELETE",
      body: JSON.stringify({
        dir: url,
      }),
    });
  }

  static async getDirectoryTree(url) {
    return await API.requestJson(
      `/api/directory/tree?dir=${encodeURIComponent(url)}`
    );
  }

  static async getFile(path) {
    return await API.requestJson(`/api/file?path=${encodeURIComponent(path)}`, {
      method: "GET",
    });
  }

  static async moveFile(from, to) {
    return await API.requestJson(`/api/file`, {
      method: "PUT",
      body: JSON.stringify({
        from,
        to,
      }),
    });
  }

  static async removeFile(url) {
    return await API.requestJson(`/api/file`, {
      method: "Delete",
      body: JSON.stringify({
        file: url,
      }),
    });
  }

  static async upload(file, path, onProgress = () => {}) {
    if (file.size < 1) {
      throw new Error("File size is null");
    }

    const kb = 1024;
    const mb = 1024 * kb;
    const chunkSize = 2 * mb;

    let written = null;
    while (written < file.size) {
      let chunk;
      if (written === null) {
        chunk = file.slice(0, 0);
      } else {
        chunk = file.slice(written, written + chunkSize);
      }

      const url = new URL("/api/file", location.origin);
      url.search = Object.entries({
        name: file.name,
        path: path,
        size: file.size,
      })
        .map(([key, value]) => {
          return `${encodeURIComponent(key)}=${encodeURIComponent(value)}`;
        })
        .join("&");

      const response = await retry(() =>
        API.requestJson(url, {
          method: "POST",
          body: chunk,
          headers: (() => {
            const h = clone(API.ajaxHeaders());
            delete h["Content-Type"];
            return h;
          })(),
        })
      );

      try {
        onProgress({
          id: response.id,
          progress: Math.floor((response.written / file.size) * 100),
        });
      } catch (e) {
        console.error(e);
      }

      written = response.written;

      if (response.done) {
        return response.file;
      }
    }
  }

  static async getCategories() {
    return await API.requestJson(`/api/categories`);
  }

  static async updateCategory(slug, data) {
    return await API.requestJson(`/api/categories/${slug}`, {
      method: "PUT",
      body: JSON.stringify(data),
    });
  }

  static async removeCategory(slug) {
    return await API.requestJson(`/api/categories/${slug}`, {
      method: "DELETE",
    });
  }

  static async getTags() {
    return await API.requestJson(`/api/tags`);
  }

  static async updateTag(slug, data) {
    return await API.requestJson(`/api/tags/${slug}`, {
      method: "PUT",
      body: JSON.stringify(data),
    });
  }

  static async removeTag(slug) {
    return await API.requestJson(`/api/tags/${slug}`, {
      method: "DELETE",
    });
  }

  static async listApiKeys(name) {
    return await API.requestJson(`/api/users/api_keys`, {
      method: "GET",
    });
  }

  static async getApiKey(id) {
    return await API.requestJson(`/api/users/api_keys/${id}`, {
      method: "GET",
    });
  }

  static async createApiKey(description) {
    const data = await API.requestJson(`/api/users/api_keys`, {
      method: "POST",
      body: JSON.stringify({
        description,
      }),
    });
    return data.id;
  }

  static async removeApiKey(id) {
    return await API.requestJson(`/api/users/api_keys/${id}`, {
      method: "DELETE",
    });
  }

  static async regenerateApiKey(id) {
    const data = await API.requestJson(`/api/users/api_keys/${id}/regenerate`, {
      method: "PUT",
    });
    if (data.description === Config.reservedApiKey) {
      const date = new Date();
      date.setFullYear(date.getFullYear() + 4);
      document.cookie = `AUTH=${
        data.token
      };expires=${date.toUTCString()};path=/`;
    }
    return data.token;
  }

  static async changeApiKeyDesctiption(id, description) {
    return await API.requestJson(`/api/users/api_keys/${id}`, {
      method: "PUT",
      body: JSON.stringify({
        description,
      }),
    });
  }
}

window.API = API;
