import { useState } from 'react';
import { FiSend } from 'react-icons/fi';

interface ChatbotInputProps {
  disabled?: boolean;
  onSend: (message: string) => void;
}

export default function ChatbotInput({ disabled = false, onSend }: ChatbotInputProps) {
  const [value, setValue] = useState('');

  const sendMessage = () => {
    const message = value.trim();
    if (!message || disabled) return;
    onSend(message);
    setValue('');
  };

  return (
    <form
      className="chatbot-input"
      onSubmit={(event) => {
        event.preventDefault();
        sendMessage();
      }}
    >
      <textarea
        value={value}
        onChange={(event) => setValue(event.target.value)}
        onKeyDown={(event) => {
          if (event.key === 'Enter' && !event.shiftKey) {
            event.preventDefault();
            sendMessage();
          }
        }}
        placeholder="Ask anything about orders, products, articles..."
        aria-label="Nhập câu hỏi cho NovaNews Assistant"
        rows={1}
        disabled={disabled}
      />
      <button
        className="chatbot-input__send"
        type="submit"
        aria-label="Gửi câu hỏi"
        disabled={!value.trim() || disabled}
      >
        <FiSend aria-hidden="true" />
      </button>
    </form>
  );
}