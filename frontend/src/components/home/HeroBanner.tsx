import React from 'react';
import { FiChevronLeft, FiChevronRight } from 'react-icons/fi';
import HeroImage from '../../assets/image/banners/hero.png';
import './HeroBanner.css';

const HeroBanner: React.FC = () => {
  return (
    <section className="hero-banner" aria-label="Khuyến mãi iPhone 17">
      <img
        className="hero-banner__image"
        src={HeroImage}
        alt="iPhone 17 - Sắm Như Ý, Trả Nhẹ Ví"
      />

      <button className="hero-banner__arrow hero-banner__arrow--previous" type="button" aria-label="Banner trước">
        <FiChevronLeft size={25} />
      </button>

      <button className="hero-banner__arrow hero-banner__arrow--next" type="button" aria-label="Banner tiếp theo">
        <FiChevronRight size={25} />
      </button>

      <div className="hero-banner__pagination" aria-label="Vị trí banner">
        {Array.from({ length: 10 }, (_, index) => (
          <span
            key={index}
            className={`hero-banner__dot${index === 1 ? ' hero-banner__dot--active' : ''}`}
            aria-hidden="true"
          />
        ))}
      </div>
    </section>
  );
};

export default HeroBanner;
