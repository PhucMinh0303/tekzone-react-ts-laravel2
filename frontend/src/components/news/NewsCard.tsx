import React from 'react';
import './NewsCard.css';

export interface NewsItem {
  id: string;
  title: string;
  image: string;
  timeAgo: string; // Ví dụ: "1 giờ trước"
  link: string;
}

interface NewsCardProps {
  item: NewsItem;
}

const NewsCard: React.FC<NewsCardProps> = ({ item }) => {
  return (
    <a
      href={item.link}
      className="news-card"
    >
      <div className="news-card__image-wrap">
        <img
          className="news-card__image"
          src={item.image}
          alt={item.title}
        />
      </div>

      <div className="news-card__body">
        <h3 className="news-card__title">{item.title}</h3>
        <time className="news-card__time">{item.timeAgo}</time>
      </div>
    </a>
  );
};

export default NewsCard;
