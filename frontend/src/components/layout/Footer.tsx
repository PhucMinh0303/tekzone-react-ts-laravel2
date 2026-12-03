import React from 'react';
import {
  FaApple,
  FaFacebookF,
  FaYoutube,
} from 'react-icons/fa';
import {
  FiCheckCircle,
  FiMessageCircle,
  FiRotateCcw,
  FiShield,
  FiTruck,
} from 'react-icons/fi';
import LogoTopZone from '../../assets/image/logo/logo_topzone.png';
import './Footer.css';

const benefits = [
  { icon: FiCheckCircle, label: <>Mẫu mã đa dạng,<br />chính hãng</> },
  { icon: FiTruck, label: 'Giao hàng toàn quốc' },
  { icon: FiShield, label: <>Bảo hành có cam kết<br />tới 12 tháng</> },
  { icon: FiRotateCcw, label: <>Có thể đổi trả tại<br />Thegioididong và DienmayXANH</> },
];

const footerLinks = [
  {
    title: 'Hệ thống cửa hàng',
    links: ['Xem 86 cửa hàng', 'Nội quy cửa hàng', 'Chất lượng phục vụ', 'Chính sách bảo hành & đổi trả'],
  },
  {
    title: 'Hỗ trợ khách hàng',
    links: ['Điều kiện giao dịch chung', 'Hướng dẫn mua hàng online', 'Chính sách giao hàng', 'Hướng dẫn thanh toán'],
  },
  {
    title: 'Về thương hiệu TopZone',
    links: ['Tích điểm Quà tặng VIP', 'Giới thiệu TopZone', 'Bán hàng doanh nghiệp', 'Chính sách xử lý dữ liệu cá nhân'],
  },
  {
    title: 'Trung tâm bảo hành TopCare',
    links: ['Giới thiệu TopCare'],
  },
];

const partnerSites = [
  { name: 'thegioididong', className: 'footer__partner--thegioididong' },
  { name: 'Điện máy XANH', className: 'footer__partner--dienmayxanh' },
  { name: 'Bách hóa XANH', className: 'footer__partner--bachhoaxanh' },
  { name: 'NHÀ THUỐC AN KHANG', className: 'footer__partner--ankhang' },
  { name: 'AVAKids', className: 'footer__partner--avakids' },
  { name: 'VIỆC LÀM', className: 'footer__partner--vieclam' },
  { name: 'eraBlue', className: 'footer__partner--erablue' },
  { name: 'Thợ điện máy XANH', className: 'footer__partner--thodienmayxanh' },
];

const Footer: React.FC = () => (
  <footer className="site-footer">
    <div className="footer__benefits" aria-label="Cam kết dịch vụ">
      <div className="footer__benefits-inner">
        {benefits.map(({ icon: Icon, label }, index) => (
          <div className="footer__benefit" key={index}>
            <Icon className="footer__benefit-icon" aria-hidden="true" />
            <p>{label}</p>
          </div>
        ))}
      </div>
    </div>

    <div className="footer__main">
      <div className="footer__columns">
        <section className="footer__contact" aria-labelledby="footer-contact-title">
          <a className="footer__brand" href="#" aria-label="TopZone trang chủ">
            <img src={LogoTopZone} alt="TopZone" />
            <span className="footer__brand-divider" aria-hidden="true" />
            <span className="footer__premium">
              <FaApple aria-hidden="true" />
              <small>Premium<br />Reseller</small>
            </span>
          </a>

          <h2 id="footer-contact-title">Tổng đài</h2>
          <p>
            Mua hàng: <a href="tel:1900969642">1900.9696.42</a> (8:00 - 21:30)
          </p>
          <p>
            Khiếu nại: <a href="tel:1900986843">1900.9868.43</a> (8:00 - 21:30)
          </p>
          <p className="footer__social-title">Kết nối với chúng tôi</p>
          <div className="footer__socials">
            <a href="#" aria-label="Facebook"><FaFacebookF /></a>
            <a href="#" aria-label="YouTube"><FaYoutube /></a>
            <a className="footer__social-zalo" href="#" aria-label="Zalo">Zalo</a>
          </div>
        </section>

        {footerLinks.map((column) => (
          <nav className="footer__link-column" aria-label={column.title} key={column.title}>
            <h2>{column.title}</h2>
            {column.links.map((link, index) => (
              <a className={column.title.startsWith('Về') && index === 0 ? 'footer__vip-link' : undefined} href="#" key={link}>
                {link}
              </a>
            ))}
          </nav>
        ))}
      </div>

      <div className="footer__legal">
        <p>
          © 2018. Công Ty Cổ Phần Đầu Tư Điện Máy Xanh. GPDKKD: 0303217354 do Sở KH &amp; ĐT TP.HCM cấp ngày 02/01/2007.
          <br />
          Địa chỉ: 128 Trần Quang Khải, P.Tân Định, TP. Hồ Chí Minh. Địa chỉ liên hệ và gửi chứng từ: Lô T2-1.2, Đường D1,
          P.Tăng Nhơn Phú, TP.Hồ Chí Minh. Điện thoại: 028 38125960. Email: hotro@thegioididong.com.
        </p>
        <div className="footer__certifications" aria-label="Chứng nhận website">
          <span className="footer__certification footer__certification--gov">
            <FiCheckCircle aria-hidden="true" />
            <span><strong>ĐÃ THÔNG BÁO</strong><small>BỘ CÔNG THƯƠNG</small></span>
          </span>
          <span className="footer__certification footer__certification--dmca">
            <strong>DMCA</strong><span>PROTECTED</span>
          </span>
        </div>
      </div>
    </div>

    <div className="footer__partners">
      <p>Ghé thăm các website khác cùng tập đoàn MWG</p>
      <div className="footer__partner-list">
        {partnerSites.map((site) => (
          <a className={`footer__partner ${site.className}`} href="#" key={site.name}>
            {site.name}
          </a>
        ))}
      </div>
    </div>

    <div className="footer__chat" aria-hidden="true">
      <FiMessageCircle />
      <span>•••</span>
    </div>
  </footer>
);

export default Footer;