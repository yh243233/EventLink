// server.js
import express from "express";
import { createRequestHandler } from "@remix-run/express";
import { fileURLToPath } from "url";
import path from "path";

const BUILD_PATH = path.resolve("./build/server/index.js");
const build = await import(fileURLToPath(new URL(BUILD_PATH, import.meta.url)));

const app = express();
const PORT = process.env.PORT || 3000;

app.use(express.static("public"));

app.all("*", createRequestHandler({ build }));

app.listen(PORT, () => {
  console.log(`🚀 Remix Express Server is running at http://localhost:${PORT}`);
});
