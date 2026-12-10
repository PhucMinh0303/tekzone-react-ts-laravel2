import React from 'react';
import { Link } from 'react-router-dom';
import IPhoneImg from '../../assets/image/product-type/IP_Desk_26.png';
import MacImg from '../../assets/image/product-type/Mac_Desk_25.png';
import IPadImg from '../../assets/image/product-type/Ipad_Desk_25.png';
import WatchImg from '../../assets/image/product-type/Watch_Desk_26.png';
import SpeakerImg from '../../assets/image/product-type/Speaker_Desk_25.png';
import AccessoryImg from '../../assets/image/product-type/Phukien_Desk_25.png';
import './CategorySection.css';

const categories = [
  { id: 1, name: 'iPhone', image: IPhoneImg, path: '/iphone' },
  { id: 2, name: 'Mac', image: MacImg, path: '/mac' },
  { id: 3, name: 'iPad', image: IPadImg, path: '/ipad' },
  { id: 4, name: 'Watch', image: WatchImg, path: '/watch' },
  { id: 5, name: 'Tai nghe, loa', image: SpeakerImg, path: '/tai-nghe-loa' },
  { id: 6, name: 'Phụ kiện', image: AccessoryImg, path: '/phu-kien' },
];

const CategorySection: React.FC = () => {
  return (
    <section className="category-section" aria-label="Danh mục sản phẩm">
      <div className="category-section__grid">
        {categories.map((cat) => (
          <Link key={cat.id} to={cat.path} className="category-section__card">
            <img className="category-section__image" src={cat.image} alt={cat.name} />
            <h3 className="category-section__name">{cat.name}</h3>
          </Link>
        ))}
      </div>
    </section>
  );
};

export default CategorySection;
