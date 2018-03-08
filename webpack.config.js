const path = require("path");
const webpack = require("webpack");

module.exports = (env, args) => {
	const root = path.resolve("./mucha/dashboard");

	return {
		entry: {
			app: path.resolve(root, "./src/main.js"),
			vendor: path.resolve(root, "./src/vendor.js"),
		},
		output: {
			filename: args.p ? "[name].min.js" : "[name].js",
			path: path.resolve(root, "./dist"),
		},
		module: {
			loaders: [
				{
					test: /\.js$/,
					use: [
						{
							loader: "babel-loader",
						},
					],
				},
				{
					test: /\.vue$/,
					use: [
						{
							loader: "vue-loader",
							options: {
								loaders: {
									js: "babel-loader",
								},
							},
						},
					],
				},
				{
					test: /\.css$/,
					use: ["style-loader", "css-loader"],
				},
			],
		},
		plugins: [
			new webpack.optimize.ModuleConcatenationPlugin(),
			new webpack.optimize.CommonsChunkPlugin({
				name: "vendor",
				filename: args.p ? "[name].min.js" : "[name].js",
			}),
		],
	};
};
