import React from 'react';
import { FiChevronLeft, FiChevronRight } from 'react-icons/fi';
import NewsCard from './NewsCard';
import type { NewsItem } from './NewsCard';
import './TekZoneSection.css';

interface TekZoneSectionProps {
  newsList: NewsItem[];
}

const TekZoneSection: React.FC<TekZoneSectionProps> = ({ newsList }) => {
  const railRef = React.useRef<HTMLDivElement>(null);

  const scrollNews = (direction: -1 | 1) => {
    const rail = railRef.current;
    if (rail) {
      rail.scrollBy({ left: direction * rail.clientWidth * 0.8, behavior: 'smooth' });
    }
  };

  return (
    <section className="tekzone-section" aria-label="Tin tức TekZone">
      <div className="tekzone-section__content">
        <h2 className="tekzone-section__heading">TekZone</h2>

        <div className="tekzone-section__carousel">
          <button
            className="tekzone-section__arrow tekzone-section__arrow--previous"
            type="button"
            aria-label="Tin tức trước đó"
            onClick={() => scrollNews(-1)}
          >
            <FiChevronLeft size={24} />
          </button>

          <div className="tekzone-section__rail" ref={railRef}>
            {newsList.map((news) => (
              <NewsCard key={news.id} item={news} />
            ))}
          </div>

          <button
            className="tekzone-section__arrow tekzone-section__arrow--next"
            type="button"
            aria-label="Tin tức tiếp theo"
            onClick={() => scrollNews(1)}
          >
            <FiChevronRight size={24} />
          </button>
        </div>
      </div>
    </section>
  );
};

export default TekZoneSection;
