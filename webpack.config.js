const path = require("path");
const webpack = require("webpack");
const VueLoaderPlugin = require("vue-loader/lib/plugin");
const HtmlWebPackPlugin = require("html-webpack-plugin");
const ScriptExtHtmlWebpackPlugin = require("script-ext-html-webpack-plugin");
const MiniCssExtractPlugin = require("mini-css-extract-plugin");
const CopyWebpackPlugin = require("copy-webpack-plugin");

module.exports = (_, args) => {
  const root = path.resolve("./dashboard");

  return {
    entry: {
      app: path.resolve(root, "./src/main.js"),
    },
    context: root,
    output: {
      filename: "[name].js",
      chunkFilename: "[name].bundle.js",
      path: path.resolve(root, "./dist"),
      publicPath: "/dashboard/dist/",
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
      new HtmlWebPackPlugin({
        template: "./src/index.html",
        filename: "index.html",
        hash: true,
        inject: "head",
      }),
      new ScriptExtHtmlWebpackPlugin({
        defaultAttribute: "defer",
      }),
      new CopyWebpackPlugin([{ from: "./src/img", to: "img" }]),
      new VueLoaderPlugin(),
      new webpack.DefinePlugin({
        "process.env.NODE_ENV": JSON.stringify(
          args.mode === "development" ? "development" : "production"
        ),
        ENV: JSON.stringify(
          args.mode === "development" ? "development" : "production"
        ),
      }),
    ],
    optimization: {
      minimize: !(args.hasOwnProperty("mode") && args.mode === "development"),
      runtimeChunk: "single",
      splitChunks: {
        cacheGroups: {
          vendors: {
            test: /[\\/]node_modules[\\/]/,
            name: "vendors",
            enforce: true,
            chunks: "initial",
          },
        },
      },
    },
    devtool: false,
  };
};
