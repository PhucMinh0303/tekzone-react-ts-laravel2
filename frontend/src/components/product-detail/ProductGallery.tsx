import { useState } from 'react';

interface ProductGalleryProps {
  name: string;
  images: string[];
}

export default function ProductGallery({ name, images }: ProductGalleryProps) {
  const [selectedImage, setSelectedImage] = useState(0);
  const image = images[selectedImage];
  return (
    <section className="product-detail__gallery" aria-label={`Hình ảnh ${name}`}>
      <div className="product-detail__main-image">
        {image ? <img src={image} alt={name} /> : <span>Chưa có hình ảnh</span>}
      </div>
      <div className="product-detail__thumbnails">
        {images.map((url, index) => (
          <button type="button" key={`${url}-${index}`} onClick={() => setSelectedImage(index)}
            aria-label={`Xem ảnh ${index + 1} của ${name}`} aria-pressed={selectedImage === index}>
            <img src={url} alt="" />
          </button>
        ))}
      </div>
    </section>
  );
}