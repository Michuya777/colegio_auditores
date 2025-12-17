import React from "react";

export default function Button({ onClick, children, type = "button" }) {
    return (
        <button type={type} onClick={onClick} style={{ margin: "5px" }}>
            {children}
        </button>
    );
}
