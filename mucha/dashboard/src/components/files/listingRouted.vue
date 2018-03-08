<template>
	<file-listing :directory="directory" @directoryChange="onDirectoryChange"></file-listing>
</template>

<script>
	import ListingComponent from "./listing.vue";

	export default {
		components: {
			"file-listing": ListingComponent,
		},
		data(){
			return {
				directory: this.$route.query.dir || localStorage.getItem("files_current_path") || "/",
			};
		},
		methods: {
			getFallbackDir(){
				return localStorage.getItem("files_current_path") || "/";
			},
			onDirectoryChange(dir){
				this.$router.push(`/files?dir=${encodeURIComponent(dir)}`);
			},
		},
		beforeRouteEnter(to, from, next){
			if(!to.query.dir){
				next(vm => {
					vm.$router.replace(`/files?dir=${encodeURIComponent(vm.getFallbackDir())}`);
					vm.directory = vm.getFallbackDir();
				})
			};
			next();
		},
		beforeRouteUpdate(to, from, next){
			if(!to.query.dir){
				this.directory = this.getFallbackDir();
				this.$router.push(`/files?dir=${encodeURIComponent(this.getFallbackDir())}`);
				return;
			}

			this.directory = to.query.dir;
			next();
		},
	};
</script>
