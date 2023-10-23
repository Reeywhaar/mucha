<template>
  <div class="icon">
    <img
      class="icon__image"
      :class="{ icon__thumb: isImage, 'icon__image-empty': !loaded }"
      :style="style"
      :src="icon"
      @load="loaded = true"
    />
    <div class="icon__ext" v-if="ext" :style="extStyle">{{ ext }}</div>
  </div>
</template>

<style scoped>
.icon {
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
}

.icon__image {
  height: auto;
  width: auto;
  min-width: 50px;
  min-height: 50px;
}

.icon__image-empty {
  min-width: 100px;
  min-height: 120px;
  background-size: cover;
  background-repeat: no-repeat;
  background-position: center center;
}

.icon__thumb {
  box-shadow: 0px 0px 2px rgba(0, 0, 0, 0.2);
}

.icon__ext {
  color: #444;
  opacity: 0.8;
  position: absolute;
  bottom: 0.8em;
  right: 1.6em;
}
</style>

<script>
const isImage = name => {
  return !!name.match(/\.(jpg|jpeg|png|gif)$/);
};

export default {
  props: ["url", "type", "size"],
  inject: ["$config"],
  data() {
    return {
      loaded: false
    };
  },
  computed: {
    trueSize() {
      return this.size || "128px";
    },
    style() {
      return {
        backgroundImage: this.loaded
          ? ""
          : `url("${this.$config.dashboardStaticURL(
              "/img/generic-icon.png"
            )}")`,
        maxWidth: this.trueSize,
        maxHeight: this.trueSize
      };
    },
    extStyle() {
      return {
        fontSize: `calc(${this.trueSize} / 9)`
      };
    },
    isImage() {
      return isImage(this.url);
    },
    icon() {
      if (this.type === "dir") {
        return this.$config.dashboardStaticURL("/img/dir-icon.png");
      }
      if (isImage(this.url)) {
        return this.$config.baseURL(
          `/internal/thumbs${this.url}?width=${parseInt(
            this.trueSize,
            10
          )}&height=${parseInt(this.trueSize, 10)}`
        );
      }
      return this.$config.dashboardStaticURL("/img/generic-icon.png");
    },
    ext() {
      if (this.type === "dir") {
        return null;
      }
      if (isImage(this.url)) {
        return null;
      }
      try {
        return this.url.match(/\..*?$/)[0];
      } catch (e) {
        return null;
      }
    }
  }
};
</script>
