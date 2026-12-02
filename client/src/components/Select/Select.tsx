import type { ChangeEvent } from 'react';
import './select.scss';

type Option = {
    label: string;
    value: string | null;
    disabled?: boolean;
};

type Props = {
    label?: string;
    value?: string | null;
    options?: Option[];
    onChange: (value: string) => void;
    className?: string;
};

const Select = ({ label, value, options, onChange, className = '' }: Props) => {
    const handleChange = (e: ChangeEvent<HTMLSelectElement>) => {
        onChange(e.target?.value);
    };

    return (
        <label className={`wl-select ${className ?? ''}`}>
            {label && <span>{label}</span>}
            <select className="wlp-select" onChange={handleChange} defaultValue={value ?? undefined}>
                {options?.map((option) => (
                    <option key={option.value ?? option.label} value={option.value ?? undefined}>
                        {option.label}
                    </option>
                ))}
            </select>
        </label>
    );
};

export default Select;
