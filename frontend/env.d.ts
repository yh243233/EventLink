// env.d.ts
interface ImportMetaEnv {
  readonly VITE_BACKEND_URL: string;
  // もし他にも使う env があればここに追加
  // readonly NEXT_PUBLIC_ENV: 'PRD' | 'STG';
}

interface ImportMeta {
  readonly env: ImportMetaEnv;
}