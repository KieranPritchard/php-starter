import { animate, hover } from "https://cdn.jsdelivr.net/npm/motion@15.0.1/+esm";

// Makes the button larger on hover
hover(".btn", (button) => {
    animate(button, {scale: 1.05}, {type: "spring"})
    return () => {
        animate(button, {scale: 1}, {type: "spring"})
    }
})
