import { BrowserRouter as Router, Routes, Route } from 'react-router-dom';
import Header from './components/layout/Header';
import Footer from './components/layout/Footer';
import HomePage from './page/HomePage';
import IPhonePage from './page/IPhonePage/IPhonePage';
import MacPage from './page/MacPage/MacPage';
import WatchPage from './page/WatchPage/WatchPage';
import IPadPage from './page/IPadPage/IPadPage';
import AirPodPage from './page/AirPodPage/AirPodPage';
import AccessoryPage from './page/Accessory/Accessory';

function App() {
  return (
    <Router>
      <Header />
      <Routes>
        <Route path="/" element={<HomePage />} />
        <Route path="/iphone" element={<IPhonePage />} />
        <Route path="/mac" element={<MacPage />} />
        <Route path="/watch" element={<WatchPage />} />
        <Route path="/ipad" element={<IPadPage />} />
        <Route path="/tai-nghe-loa" element={<AirPodPage />} />
        <Route path="/phu-kien" element={<AccessoryPage />} />
      </Routes>
      <Footer />
    </Router>
  );
}
export default App;
