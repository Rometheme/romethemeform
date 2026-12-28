const path = require('path');
const webpack = require('webpack');

module.exports = {
  entry: {
    index: './src/index.js',
    editor: './src/editor.tsx',
  },
  output: {
    path: path.resolve(__dirname, 'build'),
    filename: '[name].js',
    library: 'RTMForm',
    libraryTarget: 'umd',
  },
  resolve: {
    alias: {
      '@': path.resolve(__dirname, 'src'),
    },
    extensions: ['.js', '.jsx', '.ts', '.tsx'],
  },
  module: {
    rules: [
      {
        test: /\.(js|jsx|tsx|ts)$/,
        exclude: /node_modules/,
        use: {
          loader: 'esbuild-loader',
          options: {
            loader: 'tsx',
            target: 'es2015',
            jsxFactory: 'wp.element.createElement',
            jsxFragment: 'wp.element.Fragment',
          },
        },
      },
      {
        test: /\.(css|scss)$/,
        use: ['style-loader', 'css-loader'],
      },
    ],
  },
  externals: {
    react: {
      commonjs: 'react',
      commonjs2: 'react',
      amd: 'react',
      root: ['wp', 'element'],
    },
    'react-dom/client': {
      commonjs: 'react-dom/client',
      commonjs2: 'react-dom/client',
      amd: 'react-dom/client',
      root: ['wp', 'element'],
    },
    '@wordpress/element': {
      commonjs: '@wordpress/element',
      commonjs2: '@wordpress/element',
      amd: '@wordpress/element',
      root: ['wp', 'element'],
    },
    '@wordpress/api-fetch': {
      commonjs: '@wordpress/api-fetch',
      commonjs2: '@wordpress/api-fetch',
      amd: '@wordpress/api-fetch',
      root: ['wp', 'apiFetch'],
    },
  },
  plugins: [
    new webpack.DefinePlugin({
      'process.env': JSON.stringify(process.env),
    }),
  ],
};