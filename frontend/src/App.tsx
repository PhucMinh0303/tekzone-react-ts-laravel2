import { BrowserRouter as Router, Routes, Route, useLocation } from 'react-router-dom';
import Header from './components/layout/Header';
import Footer from './components/layout/Footer';
import { CartProvider } from './context/CartContext';
import HomePage from './page/HomePage';
import IPhonePage from './page/IPhonePage/IPhonePage';
import ProductDetailPage from './page/ProductDetailPage/ProductDetailPage';
import MacPage from './page/MacPage/MacPage';
import WatchPage from './page/WatchPage/WatchPage';
import IPadPage from './page/IPadPage/IPadPage';
import AirPodPage from './page/AirPodPage/AirPodPage';
import AccessoryPage from './page/Accessory/Accessory';
import CartPage from './page/CartPage/CartPage';
import CheckoutPage from './page/CheckoutPage/CheckoutPage';
import OrderSuccessPage from './page/OrderSuccessPage/OrderSuccessPage';
import Chatbot from './components/chatbot/Chatbot';

function AppRoutes() {
  const { pathname } = useLocation();
  const isCheckoutFlow = ['/cart', '/checkout', '/order-success'].includes(pathname);

  return (
    <>
      {!isCheckoutFlow && <Header />}
      <Routes>
        <Route path="/" element={<HomePage />} />
        <Route path="/iphone" element={<IPhonePage />} />
        <Route path="/iphone/:id" element={<ProductDetailPage />} />
        <Route path="/mac" element={<MacPage />} />
        <Route path="/mac/:id" element={<ProductDetailPage category="mac" />} />
        <Route path="/watch" element={<WatchPage />} />
        <Route path="/watch/:id" element={<ProductDetailPage category="watch" />} />
        <Route path="/ipad" element={<IPadPage />} />
        <Route path="/ipad/:id" element={<ProductDetailPage category="ipad" />} />
        <Route path="/tai-nghe-loa" element={<AirPodPage />} />
        <Route path="/tai-nghe-loa/:id" element={<ProductDetailPage category="tai-nghe-loa" />} />
        <Route path="/phu-kien" element={<AccessoryPage />} />
        <Route path="/phu-kien/:id" element={<ProductDetailPage category="phu-kien" />} />
        <Route path="/cart" element={<CartPage />} />
        <Route path="/checkout" element={<CheckoutPage />} />
        <Route path="/order-success" element={<OrderSuccessPage />} />
      </Routes>
      {!isCheckoutFlow && <Footer />}
    </>
  );
}

function App() {
  return (
    <CartProvider>
      <Router>
        <AppRoutes />
        <Chatbot />
      </Router>
    </CartProvider>
  );
}
export default App;
