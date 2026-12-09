import { useState } from 'react';
import ChatbotWidget from './ChatbotWidget';
import ChatbotWindow from './ChatbotWindow';
import type { ChatbotMessageData } from './ChatbotMessage';
import { products } from '../../data/productDetailData';
import './Chatbot.css';

function getLocalReply(prompt: string): Pick<ChatbotMessageData, 'content' | 'products'> {
  const normalizedPrompt = prompt.toLowerCase();

  if (/iphone|smartphone|điện thoại/.test(normalizedPrompt) && products.length > 0) {
    const product = products[0];
    return {
      content: 'Here’s an item from the current product catalog. Live inventory information is not available in this preview.',
      products: [{
        id: String(product.id),
        name: product.name,
        description: product.series,
        price: new Intl.NumberFormat('vi-VN').format(product.price) + 'đ',
        image: product.image,
        href: `/iphone/${product.id}`,
      }],
    };
  }

  if (/order|cart|invoice|revenue|đơn hàng|giỏ hàng|doanh thu/.test(normalizedPrompt)) {
    return { content: 'I can help summarize orders, pending invoices, and revenue. Connect your store data source to get a live report, or share the figures here and I’ll organize them for you.' };
  }
  if (/inventory|flash sale|product|catalog|tồn kho|sản phẩm|khuyến mãi/.test(normalizedPrompt)) {
    return { content: 'I can help shape an inventory review or Flash Sale plan. Share the products, stock levels, and target margin you want to work with, and I’ll suggest a clear strategy.' };
  }
  if (/editorial|story|article|copy|bài viết|nội dung|tin tức/.test(normalizedPrompt)) {
    return { content: 'Here are a few editorial angles to explore: a practical buyer’s guide, a comparison of the latest product trends, or a customer-focused story about choosing the right device. Tell me the topic and audience and I can draft an outline.' };
  }

  return { content: 'I’m ready to help with orders, products, and editorial planning. This chat is currently running in preview mode, so share any relevant figures or context in your message for a tailored response.' };
}

export default function Chatbot() {
  const [isOpen, setIsOpen] = useState(false);
  const [expanded, setExpanded] = useState(false);
  const [messages, setMessages] = useState<ChatbotMessageData[]>([]);

  const sendMessage = (content: string) => {
    const now = Date.now();
    const reply = getLocalReply(content);
    setMessages((currentMessages) => [
      ...currentMessages,
      { id: `${now}-user`, role: 'user', content },
      { id: `${now}-assistant`, role: 'assistant', ...reply },
    ]);
  };

  const closeChat = () => {
    setIsOpen(false);
    setExpanded(false);
    setMessages([]);
  };

  return (
    <div className="chatbot">
      {isOpen && (
        <ChatbotWindow
          messages={messages}
          expanded={expanded}
          onToggleExpanded={() => setExpanded((current) => !current)}
          onClose={closeChat}
          onSend={sendMessage}
        />
      )}
      <ChatbotWidget
        isOpen={isOpen}
        onClick={() => (isOpen ? closeChat() : setIsOpen(true))}
      />
    </div>
  );
}