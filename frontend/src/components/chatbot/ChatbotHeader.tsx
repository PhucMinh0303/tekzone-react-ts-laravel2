import { FiMaximize2, FiMinimize2, FiX } from 'react-icons/fi';

interface ChatbotHeaderProps {
  expanded: boolean;
  onToggleExpanded: () => void;
  onClose: () => void;
}

export default function ChatbotHeader({
  expanded,
  onToggleExpanded,
  onClose,
}: ChatbotHeaderProps) {
  return (
    <header className="chatbot-header">
      <div className="chatbot-header__avatar" aria-hidden="true">
        <span className="chatbot-header__bot">✦</span>
      </div>
      <div className="chatbot-header__identity">
        <strong>Trợ lý AI</strong>
        <span><i /> Online · Sẵn sàng hỗ trợ</span>
      </div>
      <button
        className="chatbot-header__action chatbot-header__expand"
        type="button"
        onClick={onToggleExpanded}
        aria-label={expanded ? 'Thu nhỏ cửa sổ chat' : 'Mở toàn màn hình'}
        title={expanded ? 'Thu nhỏ' : 'Mở toàn màn hình'}
      >
        {expanded ? <FiMinimize2 aria-hidden="true" /> : <FiMaximize2 aria-hidden="true" />}
      </button>
      <button
        className="chatbot-header__action chatbot-header__full-view"
        type="button"
        onClick={onToggleExpanded}
      >
        {expanded ? 'Thu nhỏ' : 'Full view'}
      </button>
      <button
        className="chatbot-header__action"
        type="button"
        onClick={onClose}
        aria-label="Đóng chatbot"
      >
        <FiX aria-hidden="true" />
      </button>
    </header>
  );
}
