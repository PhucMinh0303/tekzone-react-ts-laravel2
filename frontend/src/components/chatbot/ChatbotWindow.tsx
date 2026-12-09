import { useEffect, useRef } from 'react';
import ChatbotHeader from './ChatbotHeader';
import ChatbotInput from './ChatbotInput';
import ChatbotMessage from './ChatbotMessage';
import type { ChatbotMessageData } from './ChatbotMessage';

interface ChatbotWindowProps {
  messages: ChatbotMessageData[];
  expanded: boolean;
  onToggleExpanded: () => void;
  onClose: () => void;
  onSend: (message: string) => void;
}

const suggestions = [
  {
    title: 'Summarize Cart & Orders',
    description: 'Summarize the current orders in Cart, pending invoices, and total revenue.',
  },
  {
    title: 'Inventory & Flash Sale Ideas',
    description: 'Review our product catalog and suggest a Flash Sale strategy with pricing ideas.',
  },
  {
    title: 'Editorial Story Angles',
    description: 'Suggest timely story angles and draft engaging editorial copy.',
  },
];

export default function ChatbotWindow({
  messages,
  expanded,
  onToggleExpanded,
  onClose,
  onSend,
}: ChatbotWindowProps) {
  const messageListRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    const list = messageListRef.current;
    if (list) list.scrollTop = list.scrollHeight;
  }, [messages]);

  return (
    <section
      className={`chatbot-window${expanded ? ' chatbot-window--expanded' : ''}`}
      aria-label="NovaNews Admin Assistant"
    >
      <ChatbotHeader
        expanded={expanded}
        onToggleExpanded={onToggleExpanded}
        onClose={onClose}
      />
      <div className="chatbot-window__messages" ref={messageListRef} aria-live="polite">
        {messages.length === 0 ? (
          <div className="chatbot-welcome">
            <div className="chatbot-welcome__icon" aria-hidden="true">✦</div>
            <h2>Tôi có thể giúp gì cho bạn?</h2>
            <p>
              Tìm sản phẩm, so sánh, đặt hàng, kiểm tra đơn hàng: tất cả ngay trong chat.
            </p>
            <div className="chatbot-suggestions">
              {suggestions.map((suggestion) => (
                <button
                  className="chatbot-suggestion"
                  key={suggestion.title}
                  type="button"
                  onClick={() => onSend(suggestion.title)}
                >
                  <strong>{suggestion.title}</strong>
                  <span>{suggestion.description}</span>
                </button>
              ))}
            </div>
          </div>
        ) : (
          <div className="chatbot-thread">
            {messages.map((message) => (
              <ChatbotMessage key={message.id} message={message} />
            ))}
          </div>
        )}
      </div>
      <div className="chatbot-window__composer">
        <ChatbotInput onSend={onSend} />
        <span className="chatbot-window__hint">AI can make mistakes. Check important information.</span>
      </div>
    </section>
  );
}
