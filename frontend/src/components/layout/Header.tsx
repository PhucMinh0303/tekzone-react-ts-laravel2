import React from 'react';
import { FiSearch, FiShoppingBag } from 'react-icons/fi';
import LogoTopZone from '../../assets/image/logo/logo_topzone.png';
import LogoAPR from '../../assets/image/logo/APR_logo.png';
import './Header.css';

const Header: React.FC = () => {
  return (
    <header className="site-header">
      <div className="site-header__inner">
        <a className="site-header__brands" href="#" aria-label="TopZone trang chủ">
          <img className="site-header__topzone" src={LogoTopZone} alt="TopZone" />
          <span className="site-header__divider" aria-hidden="true" />
          <img className="site-header__apr" src={LogoAPR} alt="Apple Premium Reseller" />
        </a>

        <nav className="site-header__nav" aria-label="Danh mục sản phẩm">
          {['iPhone', 'Mac', 'iPad', 'Watch', 'Tai nghe, Loa', 'Phụ kiện', 'TekZone', 'TopCare'].map((item) => (
            <a key={item} href="#">
              {item}
            </a>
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
