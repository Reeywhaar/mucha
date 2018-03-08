<template>
	<div class="editor" ref="editor"></div>
</template>

<style>
.CodeMirror {
	height: 200px;
}
</style>

<style scoped>
.editor {
	box-shadow: 0px 0px 2px rgba(0, 0, 0, 0.2);
}
</style>

<script>
import CodeMirror from "codemirror";
import jsMode from "codemirror/mode/javascript/javascript.js";
import "codemirror/keymap/sublime.js";
export default {
	props: ["text"],
	mounted() {
		const editor = CodeMirror(this.$refs.editor, {
			value: this.text,
			mode: "javascript",
			keyMap: "sublime",
			indentWithTabs: true,
			tabSize: 2,
			lineNumbers: true,
			smartIndent: true,
		});

		editor.on("change", instance => {
			this.$emit("change", instance.getValue());
		});
	},
};
</script>
