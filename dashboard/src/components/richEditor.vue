<template>
	<div class="container" ref="container">
		<div class="editor" ref="editor"></div>
	</div>
</template>

<style>
.ql-container {
	height: auto;
	background: white;
}

.ql-editor {
	padding: 2px 4px;
}

.ql-toolbar.ql-snow,
.ql-container.ql-snow {
	border-color: var(--border-color);
}
</style>

<style scoped>
.container {
	display: flex;
	flex-direction: column;
}
.editor {
	flex: 1;
	min-height: 50px;
}
</style>

<script>
import "quill/dist/quill.core.css";
import "quill/dist/quill.snow.css";
import Quill from "quill";

export default {
	props: ["value"],
	mounted() {
		const quill = new Quill(this.$refs.editor, {
			theme: "snow",
			modules: {
				toolbar: [
					[{ header: [1, 2, 3, false] }],
					["bold", "italic", "underline", "strike"],
					["blockquote", "code-block"],
					["link", "image"],
					[{ list: "ordered" }, { list: "bullet" }],
					[{ align: [] }],
					[{ script: "sub" }, { script: "super" }],
					[{ indent: "-1" }, { indent: "+1" }],

					[{ color: [] }, { background: [] }],

					["clean"],
				],
			},
		});
		this.editorEl = this.$refs.container.querySelector(".ql-editor");
		if (this.editorEl.innerHTML !== this.value)
			this.editorEl.innerHTML = this.value;

		quill.on("text-change", () => {
			const text = this.processText(this.editorEl.innerHTML);
			if (text === this.value) return;
			this.$emit("input", text);
		});
	},
	methods: {
		processText(text) {
			text = text.replace(/ target="_blank"/g, "");
			return text === "<p><br></p>" ? "" : text;
		},
	},
	watch: {
		value(a, b) {
			if (this.editorEl.innerHTML !== a) this.editorEl.innerHTML = a;
		},
	},
};
</script>
