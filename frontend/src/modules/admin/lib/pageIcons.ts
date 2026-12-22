import type { Component } from 'vue'
import { BookOpen, Briefcase, FolderOpen, HandHelping, HeartHandshake, House, Info, MessageSquare, ScrollText, UsersRound } from 'lucide-vue-next'

/** The icon of each site page (content/schemas.ts keys): the sidebar and the dashboard home. */
export const pageIcons: Record<string, Component> = {
  home: House,
  about: Info,
  board: UsersRound,
  programs: BookOpen,
  services: Briefcase,
  bylaws: ScrollText,
  governance: FolderOpen,
  volunteer: HandHelping,
  donate: HeartHandshake,
  contact: MessageSquare,
}
