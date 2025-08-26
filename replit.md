# TSM Financial Management System

## Overview

This is a web-based financial management system with configurable branding. The application provides tools for managing donations, expenses, member contributions, and financial reporting with an Islamic-themed user interface. The system emphasizes cultural sensitivity through its design choices, using traditional Islamic colors (green, gold, blue) and maintaining appropriate religious context throughout the user experience.

## User Preferences

Preferred communication style: Simple, everyday language.

## System Architecture

### Frontend Architecture
- **Technology Stack**: Vanilla JavaScript with Bootstrap framework for responsive UI components
- **Styling**: CSS custom properties (CSS variables) for consistent Islamic theming with green, gold, and blue color schemes
- **Design Pattern**: Traditional multi-page application (MPA) architecture with shared JavaScript utilities
- **Responsive Design**: Bootstrap-based responsive tables and mobile-first approach

### JavaScript Architecture
- **Modular Design**: Centralized application configuration with global APP_CONFIG object
- **Initialization Pattern**: DOM content loaded event handling with sequential component initialization
- **Feature Modules**: Separated concerns for tooltips, form validation, auto-save, keyboard shortcuts, and responsive tables
- **User Experience**: Loading states and auto-save functionality for improved user interaction

### UI/UX Design Decisions
- **Cultural Theming**: Islamic color palette implementation using CSS custom properties for maintainability
- **Navigation**: Gradient-based navigation bar with hover effects and active state management
- **Accessibility**: Bootstrap tooltip integration and keyboard shortcut support
- **Form Handling**: Client-side form validation with auto-save capabilities

### Application Features
- **Financial Management**: Support for donations, expenses, and member contribution tracking
- **Reporting System**: Financial reporting capabilities with configurable currency and date formats
- **User Interface**: Dropdown menus, responsive tables, and loading state management
- **Internationalization Ready**: Configurable currency symbols, date formats, and time format preferences

## External Dependencies

### Frontend Frameworks
- **Bootstrap**: UI component framework for responsive design, tooltips, dropdowns, and form styling
- **Vanilla JavaScript**: No additional JavaScript frameworks, using native DOM APIs for maximum compatibility

### Browser APIs
- **DOM API**: Document manipulation and event handling
- **CSS Custom Properties**: Modern CSS variable support for theming
- **Bootstrap Components**: Tooltip, dropdown, and responsive utilities

### Development Dependencies
- **CSS Preprocessor**: Standard CSS with custom properties (no preprocessor required)
- **Font Stack**: System fonts (Segoe UI, Tahoma, Geneva, Verdana) for cross-platform compatibility