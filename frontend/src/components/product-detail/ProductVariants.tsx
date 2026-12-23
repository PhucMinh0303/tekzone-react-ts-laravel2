import type { ProductDetail } from '../../services/productService';

interface ProductVariantsProps {
  color: string;
  colors: ProductDetail['colors'];
  onColorChange: (color: string) => void;
}

export default function ProductVariants({ color, colors, onColorChange }: ProductVariantsProps) {
  if (colors.length === 0) return null;
  return (
    <section className="product-detail__option" aria-label="Màu sắc">
      <h2>Màu: {color}</h2>
      <div className="product-detail__colors">
        {colors.map((option) => (
          <button key={option.name} type="button" className={color === option.name ? 'is-active' : ''}
            aria-label={option.name} aria-pressed={color === option.name}
            onClick={() => onColorChange(option.name)}>
            <span style={{ backgroundColor: option.hex }} />
          </button>
        ))}
      </div>
    </section>
  );
}