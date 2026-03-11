module.exports = {
  apps: [
    {
      name: "core_system_ui",
      script: "server.js",
      env: {
        SESSION_SECRET: "your-secret",
        NODE_ENV: "production"
      }
    }
  ]
};
