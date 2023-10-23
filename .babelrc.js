const { resolve } = require("path");

module.exports = {
  presets: [
    [
      "@babel/preset-env",
      {
        targets: {
          browsers: ["> 0.25%", "android >= 5.0", "ios >= 12"]
        },
        useBuiltIns: "entry",
        corejs: "3.33.1"
      }
    ],
    [
      "@babel/preset-react",
      {
        pragma: "React.createElement",
        pragmaFrag: "React.createFragment"
      }
    ]
  ],
  plugins: [
    "@babel/plugin-syntax-dynamic-import",
    "@babel/plugin-proposal-class-properties"
  ]
};
