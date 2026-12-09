import { FiArrowUpRight } from 'react-icons/fi';

export interface ChatbotProduct {
  id: string;
  name: string;
  description: string;
  price: string;
  image?: string;
  href?: string;
}

interface ChatbotProductCardProps {
  product: ChatbotProduct;
}

export default function ChatbotProductCard({ product }: ChatbotProductCardProps) {
  return (
    <article className="chatbot-product">
      {product.image ? (
        <img src={product.image} alt="" className="chatbot-product__image" />
      ) : (
        <div className="chatbot-product__image chatbot-product__placeholder" aria-hidden="true">✦</div>
      )}
      <div className="chatbot-product__details">
        <strong>{product.name}</strong>
        <span>{product.description}</span>
        <b>{product.price}</b>
      </div>
      {product.href && (
        <a
          className="chatbot-product__link"
          href={product.href}
          aria-label={`Xem ${product.name}`}
        >
          <FiArrowUpRight aria-hidden="true" />
        </a>
      )}
    </article>
  );
}