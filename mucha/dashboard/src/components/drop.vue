<template>
	<div class="drop" @drop="onDrop" ref="drop" @click="openSelectFile">
		<h3>DROP or CLICK</h3>
		<input class="drop__input" type="file" ref="fileInput" @change="onFileSelect" multiple="true">
	</div>
</template>

<style scoped>
	.drop{
		padding: 10px;
		cursor:pointer;
		background-color: hsl(0,0%,90%);
		display: flex;
		justify-content: center;
		align-items:center;
	}

	.drop__input{
		display:none;
	}
</style>

<script>
	export default {
		mounted(){
			this.$refs.drop.addEventListener("dragover", (e)=>{
				e.preventDefault();
			});
		},
		methods:{
			openSelectFile(){
				this.$refs.fileInput.click();
			},
			onFileSelect(event){
				this.$emit("dropped", Array.from(event.target.files));
			},
			onDrop(event){
				event.preventDefault();
				this.$emit("dropped", Array.from(event.dataTransfer.files));
			}
		}
	}
</script>
