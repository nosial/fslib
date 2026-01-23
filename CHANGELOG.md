# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.2] - 2026-01-22

This update introduces a new parameter for the majority of IO functions while maintaining backward compatibility, the
parameter `$normalizePath` allows users to specify whether they want the file paths to be normalized before processing.


## [1.0.1] - 2026-01-22

This update introduces a critical bug fix

### Fixed 
 - Fixed misused IOException where the incorrect parameters are being passed


## [1.0.0] - 2026-01-15

This is the initial release of fslib