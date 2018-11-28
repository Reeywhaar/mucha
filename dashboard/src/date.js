import moment from "moment";

export default class {
	static template = "YYYY-MM-DD HH:mm:ss";
	static now() {
		const date = moment()
			.utc()
			.format(this.template);
		return date;
	}

	static toLocal(date) {
		const out = moment
			.utc(date, this.template, false)
			.local()
			.format(this.template);
		return out;
	}

	static toUTC(date) {
		const out = moment(date, this.template).format(this.template);
		return out;
	}
}
