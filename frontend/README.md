# React + TypeScript + Vite

## Kết nối danh mục sản phẩm

Frontend đọc sản phẩm đang bán từ `/api/catalog/products` và chi tiết từ
`/api/catalog/products/{ma_hang_hoa}`. Tạo sản phẩm trong trang quản trị và chọn
trạng thái **Đang bán** để sản phẩm xuất hiện trên website. Bản nháp và sản phẩm
ẩn không xuất hiện trong danh mục công khai.

Khi chạy Vite, `/api` được proxy tới `http://127.0.0.1:8000` mặc định. Đặt
`VITE_BACKEND_ORIGIN` khi backend chạy tại địa chỉ khác; ví dụ với XAMPP, đặt
`VITE_API_BASE_URL=http://localhost/tekzone-react-ts-laravel2/backend/public/api`
và khởi động lại Vite. Cấu hình CORS của Laravel cần cho phép origin frontend
khi dùng URL khác origin. Trong production, đặt `VITE_API_BASE_URL` trước khi build
hoặc cấu hình reverse proxy `/api`. Ảnh tải lên cần được phục vụ qua
`backend/public/storage` trỏ tới `backend/storage/app/public`, và URL ứng dụng
backend phải truy cập được từ trình duyệt.

Giỏ hàng được lưu trên trình duyệt. Khi đặt hàng, frontend gửi tới
`POST /api/orders`; backend kiểm tra sản phẩm, giá, phiên bản và tồn kho,
lưu đơn hàng ở trạng thái chờ xử lý và trừ tồn kho. Cần chạy migration mới
trên backend trước khi sử dụng API này. Mã `TOPZONE` giảm tối đa 100.000đ.
Email người mua không bắt buộc và được lưu cùng đơn hàng; hiện chưa gửi email
xác nhận. Chưa tích hợp cổng thanh toán trực tuyến; đặt hàng không đồng nghĩa
đã thanh toán.

This template provides a minimal setup to get React working in Vite with HMR and some ESLint rules.

Currently, two official plugins are available:

- [@vitejs/plugin-react](https://github.com/vitejs/vite-plugin-react/blob/main/packages/plugin-react) uses [Oxc](https://oxc.rs)
- [@vitejs/plugin-react-swc](https://github.com/vitejs/vite-plugin-react/blob/main/packages/plugin-react-swc) uses [SWC](https://swc.rs/)

## React Compiler

The React Compiler is not enabled on this template because of its impact on dev & build performances. To add it, see [this documentation](https://react.dev/learn/react-compiler/installation).

## Expanding the ESLint configuration

If you are developing a production application, we recommend updating the configuration to enable type-aware lint rules:

```js
export default defineConfig([
  globalIgnores(['dist']),
  {
    files: ['**/*.{ts,tsx}'],
    extends: [
      // Other configs...

      // Remove tseslint.configs.recommended and replace with this
      tseslint.configs.recommendedTypeChecked,
      // Alternatively, use this for stricter rules
      tseslint.configs.strictTypeChecked,
      // Optionally, add this for stylistic rules
      tseslint.configs.stylisticTypeChecked,

      // Other configs...
    ],
    languageOptions: {
      parserOptions: {
        project: ['./tsconfig.node.json', './tsconfig.app.json'],
        tsconfigRootDir: import.meta.dirname,
      },
      // other options...
    },
  },
])

```

You can also install [eslint-plugin-react-x](https://npmx.dev/package/eslint-plugin-react-x) and [eslint-plugin-react-dom](https://npmx.dev/package/eslint-plugin-react-dom) for React-specific lint rules:

```js
// eslint.config.js
import reactX from 'eslint-plugin-react-x'
import reactDom from 'eslint-plugin-react-dom'

export default defineConfig([
  globalIgnores(['dist']),
  {
    files: ['**/*.{ts,tsx}'],
    extends: [
      // Other configs...
      // Enable lint rules for React
      reactX.configs['recommended-typescript'],
      // Enable lint rules for React DOM
      reactDom.configs.recommended,
    ],
    languageOptions: {
      parserOptions: {
        project: ['./tsconfig.node.json', './tsconfig.app.json'],
        tsconfigRootDir: import.meta.dirname,
      },
      // other options...
    },
  },
])

```
