import React from 'react';
import { Link, useLocation } from 'react-router-dom';
import { FiSearch, FiShoppingBag } from 'react-icons/fi';
import LogoTopZone from '../../assets/image/logo/logo_topzone.png';
import LogoAPR from '../../assets/image/logo/APR_logo.png';
import './Header.css';

const Header: React.FC = () => {
  const location = useLocation();

  // Định nghĩa menu với đường dẫn tương ứng
  const menuItems = [
    { name: 'iPhone', path: '/iphone' },
    { name: 'Mac', path: '/mac' },
    { name: 'iPad', path: '/ipad' },
    { name: 'Watch', path: '/watch' },
    { name: 'Tai nghe, Loa', path: '/tai-nghe-loa' },
    { name: 'Phụ kiện', path: '/phu-kien' },
    { name: 'TekZone', path: '/tekzone' },
    { name: 'TopCare', path: '/topcare' },
  ];

  return (
    <header className="site-header">
      <div className="site-header__inner">
        <Link className="site-header__brands" to="/" aria-label="TopZone trang chủ">
          <img className="site-header__topzone" src={LogoTopZone} alt="TopZone" />
          <span className="site-header__divider" aria-hidden="true" />
          <img className="site-header__apr" src={LogoAPR} alt="Apple Premium Reseller" />
        </Link>

        <nav className="site-header__nav" aria-label="Danh mục sản phẩm">
          {menuItems.map((item) => (
            <Link
              key={item.name}
              to={item.path}
              className={location.pathname === item.path ? 'active' : ''}
            >
              {item.name}
            </Link>
          ))}
        </nav>

        <div className="site-header__actions">
          <button type="button" aria-label="Tìm kiếm">
            <FiSearch size={22} />
          </button>
          <button type="button" aria-label="Giỏ hàng">
            <FiShoppingBag size={21} />
          </button>
        </div>
      </div>
    </header>
  );
};

export default Header;
