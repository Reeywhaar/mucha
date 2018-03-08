<template>
	<div class="date-input">
		<input class="date-input__input" v-model="inputValue" @input.prevent readonly @keydown="keyDown">
		<span class="date-input__now-button" @click="now">now</span>
	</div>
</template>

<style scoped>
	.date-input{
		display: inline-flex;
		align-items: baseline;
		font-size: .8em;
	}

	.date-input__input{
		font-family: Courier New, Courier, monospace;
		text-align: right;
		width: 12.3em;
	}

	.date-input__now-button{
		margin-left: .2em;
		cursor: pointer;
	}

	.date-input__now-button:hover{
		color: hsl(200, 50%, 50%);
	}
</style>

<script>
	import moment from "moment";
	import Date from "../date.js";
	import keys from "../keys.js";
	import {oneOf, inRange} from "../tools.js";


	const caretMatchers = {
		year: inRange.bind(null, 0, 4),
		month: inRange.bind(null, 5, 7),
		day: inRange.bind(null, 8, 10),
		hour: inRange.bind(null, 11, 13),
		minute: inRange.bind(null, 14, 16),
		second: inRange.bind(null, 17, 19),
	}

	const template = "YYYY-MM-DD HH:mm:ss";

	export default {
		props: ["value"],
		computed: {
			inputValue: {
				get(){
					return Date.toLocal(this.value);
				},
				set(val){
					this.$emit("input", Date.toUTC(val));
				}
			},
		},
		methods: {
			now(){
				this.inputValue = Date.now();
			},
			keyDown(e){
				if(!oneOf(e.which, keys.left, keys.right)){
					e.preventDefault();
				}
				if(oneOf(e.which, keys.up, keys.down)){
					let t = null;
					let cPos = e.target.selectionStart;
					for(let [type, fn] of Object.entries(caretMatchers)){
						if(fn(cPos)){
							t = type;
						};
					};
					if(t === null) return;
					const d = moment(this.inputValue, template).utc().add(e.which === keys.up ? 1 : -1, `${t}s`).format(template);
					this.inputValue = d;
					setImmediate(() => {
						e.target.selectionStart = cPos;
						e.target.selectionEnd = cPos;
					});
				}
			}
		}
	}
</script>
