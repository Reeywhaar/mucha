const path = require("path");
const webpack = require("webpack");
const VueLoaderPlugin = require("vue-loader/lib/plugin");

module.exports = (_, args) => {
	const root = path.resolve("./mucha/dashboard");
	const prod = args.mode === "production";

	return {
		entry: {
			app: path.resolve(root, "./src/main.js"),
		},
		output: {
			filename: prod ? "[name].min.js" : "[name].js",
			path: path.resolve(root, "./dist"),
		},
		module: {
			rules: [
				{
					test: /\.js$/,
					use: [
						{
							loader: "babel-loader",
							options: {
								presets: [
									[
										"@babel/preset-env",
										{ useBuiltIns: "entry", targets: "> 1%, not dead" },
									],
								],
								plugins: [
									"@babel/plugin-proposal-class-properties",
									"@babel/plugin-transform-regenerator",
								],
							},
						},
					],
				},
				{
					test: /\.vue$/,
					use: "vue-loader",
				},
				{
					test: /\.css$/,
					use: ["style-loader", "css-loader"],
				},
			],
		},
		plugins: [
			new VueLoaderPlugin(),
			new webpack.optimize.ModuleConcatenationPlugin(),
		],
		optimization: {
			minimize: prod,
			splitChunks: {
				chunks: "all",
			},
		},
		devtool: false,
	};
};
