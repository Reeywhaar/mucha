"use strict";

export function or(subj, ...predicates) {
	for (let predicate of predicates) {
		if (subj === predicate) {
			return true;
		}
	}

	return false;
}

export function oneOf(subj, ...predicates) {
	for (let predicate of predicates) {
		if (subj === predicate) {
			return true;
		}
	}

	return false;
}

export function inRange(min, max, subj) {
	return subj >= min && subj <= max;
}

export function readFile(file) {
	return new Promise((resolve, reject) => {
		const reader = new FileReader();
		reader.onload = function(e) {
			resolve(reader.result);
		};
		reader.readAsText(file, "utf-8");
	});
}

export async function parallel(...promises) {
	return Promise.all(promises);
}

export function delay(n) {
	return new Promise((resolve, reject) => {
		setTimeout(() => {
			resolve();
		}, n);
	});
}

export async function waitUntil(predicate) {
	while (!(await predicate())) {
		await delay(20);
	}
}

export function splitAtIndex(index, str) {
	return [str.substr(0, index), str.substr(index, str.length)];
}

export function pipe(subject, ...fns) {
	return fns.reduce((carry, fn) => {
		return fn(carry);
	}, subject);
}

export function clone(obj) {
	return pipe(
		obj,
		JSON.stringify.bind(JSON),
		JSON.parse.bind(JSON)
	);
}

export function findFirst(predicate, arr) {
	for (let item of arr) {
		if (predicate(item)) {
			return item;
		}
	}

	return null;
}

export function findWithProp(arr, propName, prop) {
	return findFirst(item => {
		return item[propName] === prop;
	}, arr);
}

export function findIndex(predicate, arr) {
	for (let i = 0; i < arr.length; i++) {
		if (predicate(arr[i])) {
			return i;
		}
	}
	return null;
}

export function flatten(arr) {
	return arr.reduce((carry, item) => {
		return carry.concat(item);
	}, []);
}

export function selectUnique(arr) {
	return arr.reduce((carry, item) => {
		if (carry.indexOf(item) === -1) {
			carry.push(item);
		}

		return carry;
	}, []);
}

export function toTitleCase(str) {
	return str.replace(/\w\S*/g, function(txt) {
		return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();
	});
}

export function substrUntil(predicate, str) {
	if (typeof predicate === "string") {
		const index = str.indexOf(predicate);
		if (!index) return str;
		return str.substr(0, index);
	}

	for (let i = 0; i < str.length; i++) {
		if (predicate(str[i], i, str)) {
			return str.substr(0, i);
		}
	}
}

export function replaceAll(search, replacement, str) {
	const s = new RegExp(`/${search}/g`);
	return str.replace(search, replacement);
}

export function sluggify(str) {
	return pipe(
		str.toLowerCase(),
		str => str.replace(/(\s|\.)/g, "-"),
		str => str.replace(/(')/g, "")
	);
}

export function invertKeyValue(obj) {
	const cp = {};
	for (let key in obj) {
		cp[obj[key]] = key;
	}
	return cp;
}

export function range(min, max) {
	if (max - min < 0) {
		return [];
	}
	return Array(max - min)
		.fill(0)
		.map((item, index) => {
			return min + index;
		});
}

export function splitFileOnChunks(file, size) {
	let start = 0;
	const chunks = [];
	while (start < file.size) {
		const end = start + size;
		chunks.push(file.slice(start, end));
		start = end;
	}

	return chunks;
}

export function eitherIf(predicate, a, b) {
	const isTrue = typeof predicate === "function" ? predicate() : !!predicate;
	return isTrue ? a : b;
}

export async function retry(fn, retries = 3, wait = 1000, onError = () => {}) {
	for (let attempts = 0; attempts < retries - 1; attempts++) {
		try {
			return await fn();
		} catch (e) {
			await onError(e);
			await delay(wait);
		}
	}
	return await fn();
}

export function promiseWhatever(promises, onError = () => {}) {
	const pass = Symbol("pass promise");
	return Promise.all(
		promises.map(promise => {
			return promise.catch(e => {
				try {
					onError(e, promise);
				} catch (e) {
					console.error(e);
				}
				return pass;
			});
		})
	).then(promises => promises.filter(x => x !== pass));
}

export function sine(width, height, x) {
	return Math.sin((x * Math.PI) / (width / 2)) * height;
}

export function moveItemInArray(arr, from, to) {
	if (from === to) return arr;
	if (from < to) to -= 1;
	const chunk = arr.splice(from, 1);
	arr.splice(to, 0, chunk[0]);
	return arr;
}

export function debounce(fn, time = 200, immediate = false) {
	let timeout;
	return function(...args) {
		var later = () => {
			timeout = null;
			if (!immediate) fn.apply(this, args);
		};
		const callNow = immediate && !timeout;
		clearTimeout(timeout);
		timeout = setTimeout(later, time);
		if (callNow) fn.apply(this, args);
	};
}

export function copyToClipboard(text) {
	const input = document.createElement("input");
	input.type = "text";
	input.value = text;
	document.body.appendChild(input);
	input.select();
	document.execCommand("Copy");
	document.body.removeChild(input);
}

export function downloadFile(file, saveName = "mucha-export") {
	const url = URL.createObjectURL(file);
	const a = document.createElement("a");
	a.download = saveName;
	a.style.display = "none";
	a.href = url;

	document.body.appendChild(a);
	a.click();
	document.body.removeChild(a);
}

export function getCookies() {
	return document.cookie.split(";").reduce((c, x) => {
		if (!x) return c;
		const [key, value] = x.split("=");
		if (!key) return c;
		c[key.trim()] = value.trim();
		return c;
	}, {});
}

export function memoize(fn) {
	let cache = null;
	let cacheSet = false;
	return () => {
		if (cacheSet) return cache;
		cache = fn();
		cacheSet = true;
		return cache;
	};
}
