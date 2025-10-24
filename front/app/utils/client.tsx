import axios, { AxiosInstance } from "axios";

// 開発環境と本番環境の切り替えのための設定
const BASE_URL = 'http://localhost:48080';
//   import.meta.env.VITE_BACKEND_URL;
//   process.env.NEXT_PUBLIC_ENV === "PRD"
//     ? process.env.NEXT_PUBLIC_ECHO_URL
//     : process.env.NEXT_PUBLIC_STG_ECHO_URL;

// クロスオリジンを許可するための設定
export const client: AxiosInstance = axios.create({
  baseURL: BASE_URL,
  withCredentials: true,
  params: {
    language: "en-US",
  },
  headers: {
    "Content-Type": "application/json",
    "Accept": 'application/json'
  },
});