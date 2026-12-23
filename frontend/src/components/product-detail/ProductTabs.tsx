import { useId, useRef, useState } from 'react';
import type { KeyboardEvent } from 'react';
import type { ProductDetail } from '../../services/productService';
import './ProductTabs.css';

type Tab = 'specifications' | 'information';

const tabs: { id: Tab; label: string }[] = [
  { id: 'specifications', label: 'Thông số kỹ thuật' },
  { id: 'information', label: 'Thông tin sản phẩm' },
];

interface ProductTabsProps {
  product: ProductDetail;
}

export default function ProductTabs({ product }: ProductTabsProps) {
  const [activeTab, setActiveTab] = useState<Tab>('specifications');
  const id = useId();
  const tabRefs = useRef<(HTMLButtonElement | null)[]>([]);

  const handleTabKeyDown = (event: KeyboardEvent<HTMLButtonElement>, index: number) => {
    let nextIndex: number;
    switch (event.key) {
      case 'ArrowRight':
        nextIndex = (index + 1) % tabs.length;
        break;
      case 'ArrowLeft':
        nextIndex = (index - 1 + tabs.length) % tabs.length;
        break;
      case 'Home':
        nextIndex = 0;
        break;
      case 'End':
        nextIndex = tabs.length - 1;
        break;
      default:
        return;
    }
    event.preventDefault();
    setActiveTab(tabs[nextIndex].id);
    tabRefs.current[nextIndex]?.focus();
  };

  return (
    <section className="product-tabs" aria-label="Chi tiết thông tin sản phẩm">
      <div className="product-tabs__list" role="tablist" aria-label="Thông tin chi tiết">
        {tabs.map((tab, index) => (
          <button
            key={tab.id}
            ref={(element) => { tabRefs.current[index] = element; }}
            id={`${id}-tab-${tab.id}`}
            type="button"
            role="tab"
            aria-selected={activeTab === tab.id}
            aria-controls={`${id}-panel-${tab.id}`}
            tabIndex={activeTab === tab.id ? 0 : -1}
            className={activeTab === tab.id ? 'is-active' : ''}
            onClick={() => setActiveTab(tab.id)}
            onKeyDown={(event) => handleTabKeyDown(event, index)}
          >
            {tab.label}
          </button>
        ))}
      </div>

      <div id={`${id}-panel-specifications`} role="tabpanel"
        aria-labelledby={`${id}-tab-specifications`} hidden={activeTab !== 'specifications'} tabIndex={0}>
        <div className="product-tabs__specifications">
          {product.specifications.length ? product.specifications.map((specification, index) => (
            <p className="product-tabs__group-content" key={`${specification.name}-${index}`}>
              <strong>{specification.name}:</strong> {specification.value}
            </p>
          )) : <p>Thông số chi tiết đang được cập nhật.</p>}
        </div>
      </div>

      <div id={`${id}-panel-information`} role="tabpanel"
        aria-labelledby={`${id}-tab-information`} hidden={activeTab !== 'information'} tabIndex={0}>
        <div className="product-tabs__information">
          {product.description
            ? <div dangerouslySetInnerHTML={{ __html: product.description }} />
            : <p>Thông tin sản phẩm đang được cập nhật.</p>}
        </div>
      </div>
    </section>
  );
}