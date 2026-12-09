import { FiMessageSquare, FiX } from 'react-icons/fi';

interface ChatbotWidgetProps {
  isOpen: boolean;
  onClick: () => void;
}

export default function ChatbotWidget({ isOpen, onClick }: ChatbotWidgetProps) {
  return (
    <button
      className={`chatbot-widget${isOpen ? ' chatbot-widget--open' : ''}`}
      type="button"
      onClick={onClick}
      aria-label={isOpen ? 'Đóng NovaNews Assistant' : 'Mở NovaNews Assistant'}
      aria-expanded={isOpen}
    >
      {isOpen ? <FiX aria-hidden="true" /> : <FiMessageSquare aria-hidden="true" />}
      {!isOpen && <span className="chatbot-widget__status" aria-hidden="true" />}
    </button>
  );
}