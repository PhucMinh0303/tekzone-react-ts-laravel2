import ChatbotProductCard from './ChatbotProductCard';
import type { ChatbotProduct } from './ChatbotProductCard';

export interface ChatbotMessageData {
  id: string;
  role: 'assistant' | 'user';
  content: string;
  products?: ChatbotProduct[];
}

interface ChatbotMessageProps {
  message: ChatbotMessageData;
}

export default function ChatbotMessage({ message }: ChatbotMessageProps) {
  const isAssistant = message.role === 'assistant';

  return (
    <article
      className={`chatbot-message chatbot-message--${message.role}`}
      aria-label={isAssistant ? 'Tin nhắn từ NovaNews Assistant' : 'Tin nhắn của bạn'}
    >
      {isAssistant && <span className="chatbot-message__avatar" aria-hidden="true">✦</span>}
      <div className="chatbot-message__body">
        <p>{message.content}</p>
        {message.products?.map((product) => (
          <ChatbotProductCard key={product.id} product={product} />
        ))}
        <time>
          {new Intl.DateTimeFormat('vi-VN', {
            hour: '2-digit',
            minute: '2-digit',
          }).format(new Date())}
        </time>
      </div>
    </article>
  );
}