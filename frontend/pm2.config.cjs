module.exports = {
	apps: [
		{
			name: "core_system_ui",
			script: "npm",
			args: "run start",
			watch: true, // 変更を監視するディレクトリを指定
			ignore_watch: ["node_modules", "logs"],
			watch_options: {
				followSymlinks: false,
			},
		},
	],
};