<template>
  <div class="img-part">
    <a :href="data.src" @click.prevent v-if="data.src">
      <img
        class="img-part__image"
        :src="viewSrc(data.src)"
        :alt="data.alt"
        v-mock="mockImage"
        @click="openSelect"
      >
    </a>
    <img class="img-part__image" :src="mockImage" :alt="data.alt" @click="openSelect" v-else>
    <div class="img-part__form">
      <input
        class="img-part__title"
        type="text"
        v-model="data.title"
        placeholder="Title"
        title="Title"
      >
      <input
        class="img-part__src"
        type="text"
        v-model="data.src"
        placeholder="Source"
        title="Source"
      >
      <textarea
        class="img-part__alt"
        v-model="data.alt"
        placeholder="Text on hover"
        title="Text on hover"
      ></textarea>
    </div>
    <popup ref="filesPopup">
      <file-listing class="file-listing" :onSelect="onImageSelect"></file-listing>
    </popup>
  </div>
</template>

<style scoped>
.img-part {
  display: grid;
  grid-template-columns: 250px auto;
  grid-column-gap: 10px;
}

.img-part__image {
  max-width: 250px;
  max-height: 350px;
  box-shadow: 0 0 2px 1px rgba(0, 0, 0, 0.15);
  cursor: pointer;
}

.img-part__title {
  display: block;
  width: 100%;
  font-size: 1.5em;
  font-family: inherit;
}

.img-part__src {
  width: 100%;
  display: block;
  margin-top: 0.2em;
}

.img-part__alt {
  width: 100%;
  min-height: 5em;
  display: block;
  font-family: inherit;
  font-size: 0.8em;
  padding: 4px;
  margin-top: 1em;
  resize: vertical;
  border: 1px solid rgba(0, 0, 0, 0.1);
}

.file-listing {
  min-width: 500px;
  width: 80vw;
  min-height: 300px;
  height: 80vh;
}
</style>

<script>
import ImgMockDirective from "../imgMockDirective.js";
import PopupComponent from "../popup.vue";
import FileListingComponent from "../files/listing.vue";

export default {
  props: ["data"],
  inject: ["$config"],
  components: {
    popup: PopupComponent,
    "file-listing": FileListingComponent
  },
  directives: {
    mock: ImgMockDirective
  },
  data() {
    return {
      mockImage: this.$config.dashboardStaticURL("/img/blank.png")
    };
  },
  mounted() {},
  methods: {
    viewSrc(src) {
      if (src.indexOf("/") !== 0) return src;
      return this.$config.staticURL(src);
    },
    onImageSelect(e, file) {
      e.preventDefault();
      this.data.src = file.url;
      this.$refs.filesPopup.close();
    },
    openSelect() {
      this.$refs.filesPopup.open();
    }
  }
};
</script>
